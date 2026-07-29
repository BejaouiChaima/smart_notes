function checkAuth() {
    fetchNotes();
}


async function fetchNotes() {
    try {
        console.log('Fetching notes...');

        const response = await fetch('../api/list_notes.php');

        const data = await response.json();

        if (data.success) {
            displayNotes(data.notes);
        } else {
            window.location.href = 'login.html';
        }

    } catch(error) {

        console.error(error);

        document.getElementById('notesContainer').innerHTML =
        `<div class="empty-state">
            <p>Error loading notes: ${error.message}</p>
         </div>`;
    }
}



function displayNotes(notes){

    const container = document.getElementById('notesContainer');


    if(notes.length === 0){

        container.innerHTML = `
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h2>No notes yet</h2>
            <p>Create your first note to get started</p>
            <a href="create_note.html" class="btn btn-primary">
            Create Note
            </a>
        </div>
        `;

        return;
    }


    container.innerHTML = notes.map(note => `

        <div class="note-card status-${note.status}">

            <div class="note-header">

                <div>

                    <h3>
                    ${escapeHtml(note.title || 'Untitled')}
                    </h3>

                    <span class="note-type">
                    ${note.type === 'task' ? '📋 Task' : '📝 Note'}
                    </span>

                </div>


                <div class="note-actions">

                    ${
                    note.type === 'task' && !note.is_done
                    ?
                    `<button onclick="markDone(${note.id})">
                    ✓
                    </button>`
                    :
                    ''
                    }


                    <button onclick="editNote(${note.id})">
                    ✏️
                    </button>


                    <button onclick="deleteNote(${note.id})">
                    🗑️
                    </button>


                </div>


            </div>


            <p class="note-content">
            ${escapeHtml(note.content || '')}
            </p>


        </div>


    `).join('');

}




async function markDone(id){

    const formData = new FormData();

    formData.append('id',id);


    const response = await fetch('../api/update_task.php',
    {
        method:'POST',
        body:formData
    });


    const data = await response.json();


    if(data.success){
        fetchNotes();
    }

}



function editNote(id){

    window.location.href =
    `create_note.html?id=${id}`;

}



async function deleteNote(id){


    if(confirm("Are you sure you want to delete this note?")){


        const formData = new FormData();

        formData.append('id',id);


        const response =
        await fetch('../api/delete_note.php',
        {
            method:'POST',
            body:formData
        });


        const data =
        await response.json();


        if(data.success){
            fetchNotes();
        }


    }

}



function logout(){

    if(confirm("Are you sure you want to logout?")){


        fetch('../api/logout.php')
        .then(()=>{

            window.location.href="home.html";

        });


    }

}



function escapeHtml(text){

    const div=document.createElement('div');

    div.textContent=text;

    return div.innerHTML;

}



// Notifications


async function loadNotifications(){

    const response =
    await fetch('../api/get_notifications.php');


    const data =
    await response.json();


    if(data.success){

        displayNotifications(
            data.notifications,
            data.unread_count
        );

    }

}



function toggleNotificationDropdown(){

    const dropdown =
    document.getElementById('notificationDropdown');


    dropdown.classList.toggle('open');


    if(dropdown.classList.contains('open')){

        loadNotifications();

    }

}



async function markNotificationRead(notificationId){

    await fetch('../api/mark_notification_read.php',
    {

        method:'POST',

        headers:{
            'Content-Type':'application/json'
        },

        body:JSON.stringify({
            notification_id:notificationId
        })

    });


    loadNotifications();

}



// Important pour tes onclick HTML
window.logout = logout;
window.markDone = markDone;
window.deleteNote = deleteNote;
window.editNote = editNote;
window.toggleNotificationDropdown = toggleNotificationDropdown;


// lancement
checkAuth();