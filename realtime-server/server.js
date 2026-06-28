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
let collaborators = {};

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

    socket.on("editor-active", (data) => {
    socket.to(data.docId).emit("editor-active", data);
});

    console.log("User connected:", socket.id);

    socket.on("join-document", ({ docId, username }) => {
    socket.join(docId);

    userRooms[socket.id] = docId;
    usernames[socket.id] = username;

    if (!documents[docId]) documents[docId] = "";
    if (!titles[docId]) titles[docId] = "Untitled Document";

    socket.emit("load-document", documents[docId]);
    socket.emit("load-title", titles[docId]);

    // 🔥 INIT collaborators per doc
    if (!collaborators[docId]) {
        collaborators[docId] = [];
    }

    // tambah user kalau belum ada
    if (!collaborators[docId].includes(username)) {
        collaborators[docId].push(username);
    }

    io.to(docId).emit("collaborators-update", collaborators[docId]);
    emitOnlineUsers(docId);
});

socket.on("refresh-collaborators", (docId) => {
    io.to(docId).emit("collaborators-update", collaborators[docId] || []);
});

socket.on("disconnect", () => {
    const docId = userRooms[socket.id];
    const username = usernames[socket.id];

    delete usernames[socket.id];
    delete userRooms[socket.id];

    if (docId && collaborators[docId]) {
        collaborators[docId] = collaborators[docId].filter(u => u !== username);

        io.to(docId).emit("collaborators-update", collaborators[docId]);
    }

    if (docId) {
        setTimeout(() => {
            emitOnlineUsers(docId);
        }, 100);
    }
});

    socket.on("send-changes", ({ docId, content }) => {
    console.log("===== EDIT =====");
    console.log("Socket:", socket.id);
    console.log("Username:", usernames[socket.id]);

    documents[docId] = content;

    socket.to(docId).emit("receive-changes", content);

    const username = usernames[socket.id] || "Someone";
    io.to(docId).emit("activity-update", `${username} edited document`);
});

    socket.on("send-title", ({ docId, title }) => {
        titles[docId] = title;
        socket.to(docId).emit("receive-title", title);
    });

    socket.on("typing", (docId) => {
    console.log("===== TYPING =====");
    console.log("Socket:", socket.id);
    console.log("Username:", usernames[socket.id]);

    const username = usernames[socket.id] || "Someone";
    socket.to(docId).emit("user-typing", username);
});

    socket.on("send-comment", (data) => {
    socket.to(data.docId).emit("receive-comment", data);
    });
});

server.listen(3001, '0.0.0.0', () => {
    console.log("Realtime server running on port 3001");
});