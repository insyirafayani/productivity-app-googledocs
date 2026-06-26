<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">

                <input
                    id="document-title"
                    type="text"
                    value="{{ $document->title }}"
                    class="text-3xl font-bold w-full mb-4 border rounded p-3"
                />

                <div class="flex justify-between mb-2">
                    <p id="status" class="text-gray-500">
                        Saved
                    </p>

                    <p id="online-users" class="text-green-600 font-semibold">
                        Online: -
                    </p>
                </div>

                <p id="typing-status" class="text-blue-500 mb-3 italic"></p>

                <textarea
                    id="editor"
                    class="w-full border rounded p-4"
                    style="height: 500px;"
                    placeholder="Mulai mengetik..."
                >{{ $document->content }}</textarea>

            </div>
        </div>
    </div>

<script src="https://cdn.socket.io/4.8.1/socket.io.min.js"></script>

<script>
const editor = document.getElementById('editor');
const status = document.getElementById('status');
const titleInput = document.getElementById('document-title');
const onlineUsers = document.getElementById('online-users');
const typingStatus = document.getElementById('typing-status');

const socket = io("http://localhost:3001");
const docId = "{{ $document->id }}";

let timeout = null;
let titleTimeout = null;
let typingTimeout = null;
let isRemoteUpdate = false;

socket.on("connect", () => {
    socket.emit("join-document", {
        docId: docId,
        username: "{{ auth()->user()->name }}"
    });
});

socket.on("online-users", users => {
    if (users.length === 0) {
        onlineUsers.innerText = "Online: -";
    } else {
        onlineUsers.innerText = "Online: " + users.join(", ");
    }
});

socket.on("user-typing", (username) => {
    typingStatus.innerText = username + " is typing...";

    clearTimeout(typingTimeout);

    typingTimeout = setTimeout(() => {
        typingStatus.innerText = "";
    }, 2000);
});

socket.on("load-document", content => {
    if (content && content.length > 0) {
        editor.value = content;
    }
});

socket.on("load-title", title => {
    if (title) titleInput.value = title;
});

socket.on("receive-changes", content => {
    isRemoteUpdate = true;
    editor.value = content;
    isRemoteUpdate = false;
});

socket.on("receive-title", title => {
    titleInput.value = title;
});

editor.addEventListener('input', function () {

    socket.emit("typing", docId);

    if (!isRemoteUpdate) {
        socket.emit("send-changes", {
            docId: docId,
            content: editor.value
        });
    }

    status.innerText = "Saving...";

    clearTimeout(timeout);

    timeout = setTimeout(() => {
        fetch('/documents/{{ $document->id }}/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                content: editor.value
            })
        })
        .then(response => response.json())
        .then(() => {
            status.innerText = "Saved";
        });
    }, 500);
});

titleInput.addEventListener('input', function () {

    socket.emit("send-title", {
        docId: docId,
        title: titleInput.value
    });

    clearTimeout(titleTimeout);

    titleTimeout = setTimeout(() => {
        fetch('/documents/{{ $document->id }}/title', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                title: titleInput.value
            })
        });
    }, 500);
});
</script>
</x-app-layout>