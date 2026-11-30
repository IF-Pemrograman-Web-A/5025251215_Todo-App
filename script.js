const API_URL = "api.php";
const taskListEl = document.getElementById("taskList");
const addForm = document.getElementById("addForm");
const currentType = taskListEl ? taskListEl.dataset.type : "Personal";

async function loadTasks() {
    try {
        const res = await fetch(`${API_URL}?type=${encodeURIComponent(currentType)}`);
        const json = await res.json();

        if (!res.ok) {
            taskListEl.innerHTML = `<p>Error: ${json.message}</p>`;
            return;
        }

        const tasks = json.data;
        if (tasks.length === 0) {
            taskListEl.innerHTML = "<p>Belum ada tugas.</p>";
            return;
        }

        taskListEl.innerHTML = "";
        tasks.forEach(task => {
            const div = document.createElement("div");
            div.className = "task";
            div.innerHTML = `
                <div class="task-content">
                    <b>${escapeHtml(task.name)}</b>
                    <p>${escapeHtml(task.description)}</p>
                </div>
                <div class="task-actions">
                    <span class="${task.status === 'Completed' ? 'done' : 'pending'}">
                        ${task.status}
                    </span>
                    <button type="button" class="btn-edit" onclick="editTask(${task.id}, '${escapeAttr(task.name)}', '${escapeAttr(task.description)}', '${task.status}')">
                        Edit
                    </button>
                    <button type="button" class="btn-delete" onclick="deleteTask(${task.id})">
                        Delete
                    </button>
                </div>
            `;
            taskListEl.appendChild(div);
        });
    } catch (err) {
        taskListEl.innerHTML = "<p>Gagal terhubung ke API.</p>";
    }
}

if (addForm) {
    addForm.addEventListener("submit", async function (e) {
        e.preventDefault();
        const payload = {
            name: document.getElementById("taskName").value,
            description: document.getElementById("taskDescription").value,
            status: document.getElementById("taskStatus").value,
            type: document.getElementById("taskType").value
        };

        const res = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const json = await res.json();

        if (res.status === 201) {
            addForm.reset();
            loadTasks();
        } else {
            alert(`Gagal (${res.status}): ${json.message}`);
        }
    });
}

async function editTask(id, oldName, oldDesc, oldStatus) {
    const newName = prompt("Edit Nama Tugas:", oldName);
    if (newName === null) return;

    const newDesc = prompt("Edit Deskripsi Tugas:", oldDesc);
    if (newDesc === null) return;

    const newStatus = prompt("Edit Status (Pending / Completed):", oldStatus);
    if (newStatus === null) return;

    const res = await fetch(`${API_URL}?id=${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: newName,
            description: newDesc,
            status: newStatus
        })
    });
    const json = await res.json();

    if (res.ok) {
        loadTasks();
    } else {
        alert(`Gagal update (${res.status}): ${json.message}`);
    }
}

async function deleteTask(id) {
    if (!confirm("Yakin hapus tugas ini?")) return;

    const res = await fetch(`${API_URL}?id=${id}`, {
        method: "DELETE"
    });
    const json = await res.json();

    if (res.ok) {
        loadTasks();
    } else {
        alert(`Gagal hapus (${res.status}): ${json.message}`);
    }
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

function escapeAttr(text) {
    return String(text).replace(/'/g, "\\'").replace(/"/g, "&quot;");
}

const MODE_KEY = "todo-theme";
const modeButton = document.getElementById("modeButton");

function applyMode(mode) {
    if (mode === "dark") {
        document.body.classList.add("dark");
        modeButton.textContent = "🌙 Dark Mode";
    } else {
        document.body.classList.remove("dark");
        modeButton.textContent = "🌞 Light Mode";
    }
    localStorage.setItem(MODE_KEY, mode);
}

const savedMode = localStorage.getItem(MODE_KEY) || "light";
if (modeButton) {
    applyMode(savedMode);
    modeButton.addEventListener("click", function () {
        const current = document.body.classList.contains("dark") ? "dark" : "light";
        applyMode(current === "dark" ? "light" : "dark");
    });
}

if (taskListEl) loadTasks();