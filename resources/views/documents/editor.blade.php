<x-app-layout>
<div id="toast"
     class="hidden fixed top-5 right-5 bg-green-500 text-white px-5 py-3 rounded-xl shadow-lg z-50">
</div>
<div class="min-h-screen bg-slate-100 py-8">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Dokumen
            </h1>

            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-sm">
                <div class="w-10 h-10 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

                <span class="font-medium text-gray-700">
                    {{ auth()->user()->name }}
                </span>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="grid md:grid-cols-2 gap-5 mb-5">

            <!-- Aktivitas -->
            <div class="bg-white rounded-2xl shadow-sm border p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-bold mb-3">
                            Aktivitas
                        </h3>

                        <p id="activity-status" class="text-gray-500">
                            Last activity: No activity yet
                        </p>

                        <p id="typing-status" class="text-blue-500 italic mt-3"></p>
                    </div>

                    <div class="w-4 h-4 rounded-full bg-green-400"></div>
                </div>
            </div>

            <!-- Online -->
            <div class="bg-white rounded-2xl shadow-sm border p-6">
                <h3 class="text-xl font-bold mb-3">
                    User Online
                </h3>

                <p id="online-users" class="text-green-600 font-semibold">
                    Online: -
                </p>

                <p id="status" class="text-gray-500 mt-4">
                    Saved
                </p>
            </div>
        </div>

        <!-- Share Link -->
        <div class="bg-white rounded-2xl shadow-sm border p-6 mb-5">
            <h3 class="text-xl font-bold mb-4">
                Link Share
            </h3>

            <div class="flex gap-3">
                <input
                    type="text"
                    readonly
                    id="share-link"
                    value="{{ url('/shared/'.$document->share_token) }}"
                    class="w-full border rounded-xl px-4 py-3 bg-gray-50"
                >

                <button id="copy-btn"
    class="px-6 py-3 rounded-xl border border-blue-500 text-blue-600 hover:bg-blue-50">
    Copy
</button>
            </div>
        </div>

        <!-- Version History -->
        <div class="mb-5">
            <button
                id="history-btn"
                class="bg-slate-700 hover:bg-slate-800 text-white px-6 py-3 rounded-xl shadow"
            >
                Lihat Version History
            </button>
        </div>

        <div
            id="history-box"
            class="hidden bg-white rounded-2xl shadow-sm border p-6 mb-5"
        ></div>

        <!-- Editor Card -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

    <!-- LEFT SIDE : EDITOR -->
    <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border p-8">

        <!-- Title + Save -->
        <div class="flex justify-between items-center mb-6 gap-4">
            <input
                id="document-title"
                type="text"
                value="{{ $document->title }}"
                class="w-full text-4xl font-bold border-0 border-b-2 border-gray-300 focus:ring-0 focus:border-blue-500 px-0"
            />

            <button
                id="save-btn"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl whitespace-nowrap"
            >
                Save
            </button>
        </div>

        <!-- Toolbar + Editor -->
        <div class="editor-wrapper">

            <div id="custom-toolbar" class="custom-toolbar">

    <!-- Font -->
    <select id="font-family">
        <option value="arial">Arial</option>
        <option value="times-new-roman">Times New Roman</option>
        <option value="courier-new">Courier New</option>
        <option value="verdana">Verdana</option>
    </select>

    <!-- Size -->
    <select id="font-size">
        <option value="10px">10</option>
        <option value="12px">12</option>
        <option value="14px">14</option>
        <option value="16px">16</option>
        <option value="18px">18</option>
    </select>

    <!-- Paragraph -->
    <select id="paragraph-style">
        <option value="normal">Normal</option>
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
    </select>

    <div class="toolbar-divider"></div>

    <!-- Basic -->
    <button id="btn-bold"><strong>B</strong></button>
    <button id="btn-italic"><em>I</em></button>
    <button id="btn-underline"><u>U</u></button>
    <button id="btn-strike"><s>S</s></button>

    <div class="toolbar-divider"></div>

    <!-- Text Color -->
    <label class="icon-btn" title="Text Color">
        A
        <input type="color" id="text-color">
    </label>

    <!-- Highlight -->
    <label class="icon-btn" title="Highlight">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M4 20H20" stroke="currentColor" stroke-width="2"/>
            <path d="M7 16L16 7L19 10L10 19H7V16Z" stroke="currentColor" stroke-width="2"/>
        </svg>
        <input type="color" id="bg-color">
    </label>

    <div class="toolbar-divider"></div>

    <!-- Align -->
    <button id="align-left" title="Align Left">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M4 6H20" stroke="currentColor" stroke-width="2"/>
        <path d="M4 10H16" stroke="currentColor" stroke-width="2"/>
        <path d="M4 14H20" stroke="currentColor" stroke-width="2"/>
        <path d="M4 18H16" stroke="currentColor" stroke-width="2"/>
    </svg>
</button>

<button id="align-center" title="Align Center">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M4 6H20" stroke="currentColor" stroke-width="2"/>
        <path d="M6 10H18" stroke="currentColor" stroke-width="2"/>
        <path d="M4 14H20" stroke="currentColor" stroke-width="2"/>
        <path d="M6 18H18" stroke="currentColor" stroke-width="2"/>
    </svg>
</button>

    <div class="toolbar-divider"></div>

    <!-- Quote -->
    <button id="btn-quote">
        <svg viewBox="0 0 24 24">
            <path d="M7 17H3V13C3 9 5 7 8 6V9C6.5 9.5 6 10.5 6 12H7V17Z" fill="currentColor"/>
            <path d="M17 17H13V13C13 9 15 7 18 6V9C16.5 9.5 16 10.5 16 12H17V17Z" fill="currentColor"/>
        </svg>
    </button>

    <!-- Code -->
    <button id="btn-code">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M8 16L4 12L8 8" stroke="currentColor" stroke-width="2"/>
            <path d="M16 8L20 12L16 16" stroke="currentColor" stroke-width="2"/>
        </svg>
    </button>

    <div class="toolbar-divider"></div>

    <!-- Lists -->
    <button id="btn-ordered" title="Ordered List">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M10 7H20" stroke="currentColor" stroke-width="2"/>
        <path d="M10 12H20" stroke="currentColor" stroke-width="2"/>
        <path d="M10 17H20" stroke="currentColor" stroke-width="2"/>
        <path d="M4 7H6" stroke="currentColor" stroke-width="2"/>
        <path d="M4 12H6" stroke="currentColor" stroke-width="2"/>
        <path d="M4 17H6" stroke="currentColor" stroke-width="2"/>
    </svg>
</button>

<button id="btn-bullet" title="Bullet List">
    <svg viewBox="0 0 24 24" fill="none">
        <circle cx="5" cy="7" r="1.5" fill="currentColor"/>
        <circle cx="5" cy="12" r="1.5" fill="currentColor"/>
        <circle cx="5" cy="17" r="1.5" fill="currentColor"/>
        <path d="M10 7H20" stroke="currentColor" stroke-width="2"/>
        <path d="M10 12H20" stroke="currentColor" stroke-width="2"/>
        <path d="M10 17H20" stroke="currentColor" stroke-width="2"/>
    </svg>
</button>

    <div class="toolbar-divider"></div>

    <!-- Link -->
    <button id="btn-link">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M10 14L14 10" stroke="currentColor" stroke-width="2"/>
            <path d="M7 17C5 15 5 12 7 10L10 7C12 5 15 5 17 7" stroke="currentColor" stroke-width="2"/>
            <path d="M17 7C19 9 19 12 17 14L14 17C12 19 9 19 7 17" stroke="currentColor" stroke-width="2"/>
        </svg>
    </button>

    <!-- Image -->
    <button id="btn-image">
        <svg viewBox="0 0 24 24" fill="none">
            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/>
            <circle cx="9" cy="10" r="1.5" fill="currentColor"/>
            <path d="M7 16L11 12L17 16" stroke="currentColor" stroke-width="2"/>
        </svg>
    </button>

    <div class="toolbar-divider"></div>

    <!-- Clean -->
    <button id="btn-clean">Tx</button>
</div>

     <div id="editor"></div>
        </div>

        <!-- Footer -->
        <div class="flex justify-between mt-4 text-gray-500 text-sm">
            <div>
                Kata: <span id="word-count">0</span> |
                Karakter: <span id="char-count">0</span>
            </div>

            <div class="text-green-600 font-medium">
                Disimpan otomatis ✓
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE : COMMENTS -->
    <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border p-6 h-fit">

        <h3 class="text-2xl font-bold mb-5">
            Comments
        </h3>

        <div
            id="comments-box"
            class="space-y-4 max-h-[350px] overflow-y-auto mb-5"
        >
            <p class="text-gray-400 text-sm">
                No comments yet
            </p>
        </div>

        <textarea
            id="comment-input"
            rows="4"
            placeholder="Write comment..."
            class="w-full border rounded-xl p-3 resize-none"
        ></textarea>

        <button
            id="send-comment-btn"
            class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl"
        >
            Send Comment
        </button>

        <div class="bg-white rounded-2xl shadow-sm border p-6 mb-5">
    <h3 class="text-xl font-bold mb-4">
        Collaborators
    </h3>

    <div id="collaborators-list" class="space-y-2">
        @forelse($document->collaborators as $collaborator)
            <div class="px-4 py-2 bg-gray-100 rounded-lg">
                👤 {{ $collaborator->name }}
            </div>
        @empty
            <p class="text-gray-400">
                No collaborators yet
            </p>
        @endforelse
    </div>
</div>
    </div>

</div>

<script src="https://cdn.socket.io/4.8.1/socket.io.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

<script>
const copyBtn = document.getElementById('copy-btn');
const shareLink = document.getElementById('share-link');
const collaboratorsList = document.getElementById('collaborators-list');
const status = document.getElementById('status');
const titleInput = document.getElementById('document-title');
const onlineUsers = document.getElementById('online-users');
const typingStatus = document.getElementById('typing-status');
const activityStatus = document.getElementById('activity-status');
const historyBtn = document.getElementById('history-btn');
const historyBox = document.getElementById('history-box');
const saveBtn = document.getElementById('save-btn');
const commentsBox = document.getElementById('comments-box');
const commentInput = document.getElementById('comment-input');
const sendCommentBtn = document.getElementById('send-comment-btn');

const socket = io(`http://${window.location.hostname}:3001`);
const docId = "{{ $document->id }}";

let timeout = null;
let titleTimeout = null;
let typingTimeout = null;
let isRemoteUpdate = false;

var Font = Quill.import('formats/font');
Font.whitelist = ['arial', 'times-new-roman', 'courier-new', 'verdana'];
Quill.register(Font, true);

var Size = Quill.import('attributors/style/size');

Size.whitelist = [
    '10px',
    '12px',
    '14px',
    '16px',
    '18px'
];

Quill.register(Size, true);

const quill = new Quill('#editor', {
    theme: 'snow',
    modules: {
        toolbar: false
    }
});

copyBtn.addEventListener('click', async function () {
    try {
        if (navigator.clipboard) {
            await navigator.clipboard.writeText(shareLink.value);
        } else {
            shareLink.select();
            document.execCommand('copy');
        }

        alert("Link copied!");
    } catch (error) {
        console.error(error);
        alert("Copy failed");
    }
});

quill.root.innerHTML = `{!! addslashes($document->content) !!}`;
document.getElementById("btn-bold").onclick = () => {
    quill.format('bold', !quill.getFormat().bold);
};

document.getElementById("btn-italic").onclick = () => {
    quill.format('italic', !quill.getFormat().italic);
};

document.getElementById("btn-underline").onclick = () => {
    quill.format('underline', !quill.getFormat().underline);
};

document.getElementById("btn-strike").onclick = () => {
    quill.format('strike', !quill.getFormat().strike);
};

document.getElementById("font-family").onchange = function() {
    quill.format('font', this.value);
};

document.getElementById("font-size").onchange = function() {
    quill.format('size', this.value);
};

document.getElementById("paragraph-style").onchange = function() {
    if (this.value === "normal") {
        quill.format('header', false);
    } else {
        quill.format('header', this.value);
    }
};

document.getElementById("text-color").onchange = function() {
    quill.format('color', this.value);
};

document.getElementById("bg-color").onchange = function() {
    quill.format('background', this.value);
};

document.getElementById("align-left").onclick = () => {
    quill.format('align', '');
};

document.getElementById("align-center").onclick = () => {
    quill.format('align', 'center');
};

document.getElementById("btn-quote").onclick = () => {
    quill.format('blockquote', true);
};

document.getElementById("btn-code").onclick = () => {
    quill.format('code-block', true);
};

document.getElementById("btn-ordered").onclick = () => {
    quill.format('list', 'ordered');
};

document.getElementById("btn-bullet").onclick = () => {
    quill.format('list', 'bullet');
};

document.getElementById("btn-link").onclick = () => {
    let url = prompt("Masukkan URL:");
    if (url) quill.format('link', url);
};

document.getElementById("btn-image").onclick = () => {
    let url = prompt("Masukkan URL gambar:");
    if (url) {
        const range = quill.getSelection(true);
        quill.insertEmbed(range.index, 'image', url);
    }
};

document.getElementById("btn-clean").onclick = () => {
    quill.removeFormat(
        quill.getSelection()?.index || 0,
        quill.getSelection()?.length || 0
    );
};

quill.on('text-change', function (delta, oldDelta, source) {

    if (source !== 'user') return;

    const content = quill.root.innerHTML;

    socket.emit("typing", docId);

    if (!isRemoteUpdate) {
        socket.emit("send-changes", {
            docId: docId,
            content: content
        });
    }

    status.innerText = "Saving...";

    clearTimeout(timeout);

    timeout = setTimeout(() => {
        saveDocument();
    }, 500);
});

function saveDocument() {
    fetch('/documents/{{ $document->id }}/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            content: quill.root.innerHTML
        })
    })
    .then(response => {
        console.log("Status:", response.status);
        return response.json();
    })
    .then(data => {
        console.log("Response:", data);
        status.innerText = "Saved";
    })
    .catch(error => {
        console.error("Save Error:", error);
    });
}

function loadComments() {
    fetch('/documents/{{ $document->id }}/comments')
        .then(response => response.json())
        .then(comments => {

            if (comments.length === 0) {
                commentsBox.innerHTML = `
                    <p class="text-gray-400 text-sm">
                        No comments yet
                    </p>
                `;
                return;
            }

            let html = '';

            comments.forEach(comment => {
                html += `
                    <div class="border rounded-xl p-4 bg-gray-50">
                        <div class="font-bold text-sm text-blue-600">
                            ${comment.user.name}
                        </div>

                        <div class="text-gray-700 mt-2">
                            ${comment.comment}
                        </div>

                        <div class="text-xs text-gray-400 mt-2">
                            ${new Date(comment.created_at).toLocaleString()}
                        </div>
                    </div>
                `;
            });

            commentsBox.innerHTML = html;
        });
}

sendCommentBtn.addEventListener('click', function () {

    const comment = commentInput.value.trim();

    if (!comment) return;

    fetch('/documents/{{ $document->id }}/comments', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            comment: comment
        })
    })
    .then(response => response.json())
    .then(data => {
        commentInput.value = '';

        socket.emit("send-comment", {
            docId: docId,
            user: "{{ auth()->user()->name }}",
            comment: comment,
            created_at: new Date()
        });

        loadComments();
    });
});

saveBtn.addEventListener('click', function () {
    saveDocument();
});

socket.on("connect", () => {
    console.log("SOCKET CONNECTED:", socket.id);

    socket.emit("join-document", {
        docId: docId,
        username: "{{ auth()->user()->name }}"
    });
});

socket.on("online-users", users => {
    onlineUsers.innerText = users.length
        ? "Online: " + users.join(", ")
        : "Online: -";
});

socket.on("collaborators-update", (users) => {
    const box = document.getElementById("collaborators-list");

    box.innerHTML = "";

    users.forEach(name => {
        box.innerHTML += `
            <div class="px-4 py-2 bg-gray-100 rounded-lg">
                👤 ${name}
            </div>
        `;
    });
});

socket.on("receive-comment", (data) => {
    loadComments();

    status.innerText = data.user + " added a comment";

    setTimeout(() => {
        status.innerText = "Saved";
    }, 2000);
});
socket.on("user-typing", (username) => {
    console.log("RECEIVED TYPING:", username);
    typingStatus.innerText = username + " is typing...";

    clearTimeout(typingTimeout);
    typingTimeout = setTimeout(() => {
        typingStatus.innerText = "";
    }, 2000);
});

socket.on("activity-update", (activity) => {
    console.log("RECEIVED ACTIVITY:", activity);
    activityStatus.innerText = "Last activity: " + activity;
});

socket.on("load-document", content => {
    isRemoteUpdate = true;
    quill.root.innerHTML = content;
    isRemoteUpdate = false;
});

socket.on("receive-changes", content => {
    isRemoteUpdate = true;
    quill.clipboard.dangerouslyPasteHTML(content);
    isRemoteUpdate = false;
});

socket.on("load-title", title => {
    if (title) titleInput.value = title;
});

socket.on("receive-title", title => {
    titleInput.value = title;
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

historyBtn.addEventListener('click', function () {
    fetch('/documents/{{ $document->id }}/history')
        .then(response => response.json())
        .then(data => {
            historyBox.classList.remove('hidden');

            if (data.length === 0) {
                historyBox.innerHTML = "No version history yet.";
                return;
            }

            let html = `
                <h2 class="text-3xl font-bold mb-6">
                    History: ${titleInput.value}
                </h2>
            `;

            data.forEach(history => {
                html += `
                    <div class="bg-white border rounded-xl p-6 mb-6 shadow-sm">
                        
                        <div class="mb-4">
                            <p><b>User:</b> {{ auth()->user()->name }}</p>
                            <p><b>Waktu:</b> ${new Date(history.created_at).toLocaleString()}</p>
                        </div>

                        <hr class="my-4">

                        <div class="mb-5 max-h-40 overflow-auto text-gray-800">
                            ${history.content || '(Kosong)'}
                        </div>

                        <div class="flex justify-end">
                            <button
                                onclick="restoreVersion(${history.id})"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
                            >
                                Restore
                            </button>
                        </div>

                    </div>
                `;
            });

            historyBox.innerHTML = html;
        });
});

function restoreVersion(historyId) {
    fetch(`/history/${historyId}/restore`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            quill.root.innerHTML = data.content;

            status.innerText = "Version Restored!";
            setTimeout(() => {
                status.innerText = "Saved";
            }, 2000);
        }
    });
}

function updateCounter() {
    const text = quill.getText().trim();
    const words = text ? text.split(/\s+/).length : 0;
    const chars = text.length;

    document.getElementById('word-count').innerText = words;
    document.getElementById('char-count').innerText = chars;
}

quill.on('text-change', updateCounter);
setTimeout(updateCounter, 500);
loadComments();

commentInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendCommentBtn.click();
    }
});

function showToast(message) {
    const toast = document.getElementById('toast');

    toast.innerText = message;
    toast.classList.remove('hidden');

    setTimeout(() => {
        toast.classList.add('hidden');
    }, 2500);
}

</script>

<style>
/* =========================
   GENERAL
========================= */
#history-box {
    max-height: 300px;
    overflow-y: auto;
}

::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* =========================
   CUSTOM TOOLBAR
========================= */
.custom-toolbar {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 8px 12px;
    background: #fff;
    border: 1px solid #d1d5db;
    border-bottom: none;
    min-height: 50px;
    flex-wrap: wrap;
}

.custom-toolbar select {
    height: 32px;
    border: none;
    background: transparent;
    font-size: 14px;
    outline: none;
    cursor: pointer;
    padding: 0 6px;
    color: #111827;
}

#font-family {
    width: 140px;
}

#font-size {
    width: 65px;
}

#paragraph-style {
    width: 110px;
}

/* Divider */
.toolbar-divider {
    width: 1px;
    height: 22px;
    background: #d1d5db;
    margin: 0 8px;
}

/* Buttons */
.custom-toolbar button,
.icon-btn {
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #374151;
    padding: 0;
}

.custom-toolbar button:hover,
.icon-btn:hover {
    background: #f3f4f6;
}

.custom-toolbar button:active {
    transform: scale(0.96);
}

/* SVG icon */
.custom-toolbar svg {
    width: 18px;
    height: 18px;
    display: block;
    color: #374151;
}

/* Color buttons */
#text-color,
#bg-color {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.icon-btn {
    position: relative;
    font-weight: bold;
    font-size: 16px;
}

/* =========================
   QUILL
========================= */
.ql-toolbar {
    display: none !important;
}

.ql-container.ql-snow {
    border: 1px solid #dbe3ef !important;
    border-top: none !important;
    min-height: 650px;
    background: white;
}

.ql-editor {
    min-height: 620px;
    padding: 24px;
    font-size: 16px;
    line-height: 1.8;
    color: #111827;
}

/* Fonts */
.ql-font-arial {
    font-family: Arial;
}

.ql-font-times-new-roman {
    font-family: "Times New Roman";
}

.ql-font-courier-new {
    font-family: "Courier New";
}

.ql-font-verdana {
    font-family: Verdana;
}

.custom-toolbar svg {
    width: 17px;
    height: 17px;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

.custom-toolbar button {
    width: 34px;
    height: 34px;
}

#history-box {
    max-height: 700px;
    overflow-y: auto;
    padding: 10px;
    background: #f9fafb;
    border-radius: 12px;
}

#history-box hr {
    border: none;
    border-top: 1px solid #e5e7eb;
}

</style>
</x-app-layout>