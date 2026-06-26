const express = require("express");
const http = require("http");
const { Server } = require("socket.io");
const cors = require("cors");

const app = express();
app.use(cors());

const server = http.createServer(app);

const io = new Server(server, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    }
});

let documents = {};
let titles = {};

io.on("connection", (socket) => {
    console.log("User connected:", socket.id);

    socket.on("join-document", (docId) => {
        console.log("JOIN DOC:", docId);

        socket.join(docId);

        if (!documents[docId]) documents[docId] = "";
        if (!titles[docId]) titles[docId] = "Untitled Document";

        socket.emit("load-document", documents[docId]);
        socket.emit("load-title", titles[docId]);
    });

    socket.on("send-changes", ({ docId, content }) => {
        documents[docId] = content;
        socket.to(docId).emit("receive-changes", content);
    });

    socket.on("send-title", ({ docId, title }) => {
        titles[docId] = title;
        socket.to(docId).emit("receive-title", title);
    });

    socket.on("disconnect", () => {
        console.log("User disconnected");
    });
});

server.listen(3001, () => {
    console.log("Realtime server running on port 3001");
});