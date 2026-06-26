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
let userRooms = {};
let usernames = {};

function emitOnlineUsers(docId) {
    const socketIds = io.sockets.adapter.rooms.get(docId);

    if (!socketIds) {
        io.to(docId).emit("online-users", []);
        return;
    }

    const onlineNames = [...socketIds]
        .map(id => usernames[id])
        .filter(Boolean);

    io.to(docId).emit("online-users", onlineNames);
}

io.on("connection", (socket) => {
    console.log("User connected:", socket.id);

    socket.on("join-document", ({ docId, username }) => {
        socket.join(docId);

        userRooms[socket.id] = docId;
        usernames[socket.id] = username;

        if (!documents[docId]) documents[docId] = "";
        if (!titles[docId]) titles[docId] = "Untitled Document";

        socket.emit("load-document", documents[docId]);
        socket.emit("load-title", titles[docId]);

        emitOnlineUsers(docId);
    });

    socket.on("send-changes", ({ docId, content }) => {
        documents[docId] = content;
        socket.to(docId).emit("receive-changes", content);
    });

    socket.on("send-title", ({ docId, title }) => {
        titles[docId] = title;
        socket.to(docId).emit("receive-title", title);
    });

    socket.on("typing", (docId) => {
        const username = usernames[socket.id] || "Someone";
        socket.to(docId).emit("user-typing", username);
    });

    socket.on("disconnect", () => {
        const docId = userRooms[socket.id];

        delete usernames[socket.id];
        delete userRooms[socket.id];

        if (docId) {
            setTimeout(() => {
                emitOnlineUsers(docId);
            }, 100);
        }
    });
});

server.listen(3001, () => {
    console.log("Realtime server running on port 3001");
});