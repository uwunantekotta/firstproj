<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="">
<title>Audiobook — Bookmarks</title>

<link href="https://fonts.cdnfonts.com/css/formula1-display" rel="stylesheet">

<style>
/* Custom CSS provided by the user */
*, *::before, *::after { box-sizing: border-box; }

:root {
    font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    color: #fff;
}

body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a4bff 0%, #0080ff 60%, #00a4ff 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    overflow-x: hidden;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background:
    background-size: cover;
    opacity: 0.2;
    pointer-events: none;
}

/* LOGO LINK ANIMATION */
.logo a {
    text-decoration: none;
    color: inherit;
    position: relative;
    transition: 0.25s ease;
}
.logo a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0%;
    height: 2px;
    background: #fff;
    transition: 0.25s ease;
    border-radius: 50px;
}
.logo a:hover {
    color: #00f0ff;
    letter-spacing: 0.5px;
}
.logo a:hover::after {
    width: 100%;
}

header {
    width: 100%;
    max-width: 1200px;
    margin: 18px auto 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 18px;
    z-index: 1;
}

header h1 {
    font-family: 'Formula1 Display', sans-serif;
    font-size: 28px;
    margin: 0;
}

.user-info {
    text-align: right;
    font-size: 13px;
    word-break: break-all; /* Ensure long user IDs don't break layout */
    line-height: 1.2;
}

.user-info strong { font-weight: 700; }

.logout-btn {
    padding: 8px 12px;
    margin-left: 8px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.6);
    background: rgba(255,255,255,0.1);
    color: #fff;
    cursor: pointer;
    transition: 0.2s;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.2);
}

main {
    flex: 1;
    width: 100%;
    max-width: 1200px;
    margin: 30px auto;
    display: flex;
    gap: 24px;
    z-index: 1;
    padding: 0 18px;
}

/* LEFT COLUMN */
.column-left {
    flex: 1;
}

.card {
    width: 100%;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 24px 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    display: flex;
    flex-direction: column;
    align-items: center;
}

.card h2 {
    font-family: 'Formula1 Display', sans-serif;
    font-size: 24px;
    margin-bottom: 6px;
    text-align: center;
}

.card p {
    font-size: 13px;
    opacity: 0.85;
    margin-bottom: 16px;
    text-align: center;
}

input[type="text"], input[type="url"], input[type="file"], textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 8px;
    background: rgba(255,255,255,0.1);
    color: #fff;
    margin-bottom: 8px;
    font-size: 15px;
    outline: none;
    transition: 0.2s;
    resize: vertical;
}

input:focus, textarea:focus {
    border-color: #00f0ff;
    background: rgba(255,255,255,0.15);
}

.btn {
    padding: 12px 20px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: 0.2s;
}

.btn-primary { background: #fff; color: #0057ff; }
.btn-primary:hover { background: #eaeaea; }

.btn-ghost { background: rgba(255,255,255,0.25); color: #fff; border:1px solid rgba(255,255,255,0.3); }
.btn-ghost:hover { background: rgba(255,255,255,0.35); }

/* RIGHT COLUMN */
.column-right {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    border-radius: 8px;
    background: rgba(255,255,255,0.05);
    transition: 0.2s;
}

.item:hover { background: rgba(255,255,255,0.1); }

.item img {
    width: 72px;
    height: 72px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
}

.item .details {
    flex-grow: 1;
}

.item a {
    font-weight: 700;
    font-size: 15px;
    color: #fff;
    text-decoration: none;
    display: block;
    word-break: break-word;
}

.tags {
    font-size: 13px;
    opacity: 0.75;
    margin-top: 4px;
}

.actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    flex-shrink: 0;
}

#alert {
    margin-top: 12px;
    font-size: 13px;
    text-align: center;
    min-height: 18px;
}

.small {
    font-size: 13px;
    opacity: 0.8;
    margin-top: 14px;
    text-align: center;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    main {
        flex-direction: column;
        gap: 40px;
    }
    .item {
        flex-direction: row;
    }
}
</style>
</head>
<body>

<header>
    <h1 class="logo">
        <!-- Replaced Blade route helper with static link to prevent ParseError -->
        <a href="/">Audiobook</a>
    </h1>

    <div style="display:flex;align-items:center;gap:12px">
        <!-- Firebase User Info and Logout Button (Controlled by JS) -->
        <div id="firebase-auth-controls" style="display:none; align-items:center; gap:12px;">
            <div class="user-info">
                Signed in as<br><strong id="user-id-display">Loading...</strong>
            </div>
            <button id="firebase-logout-btn" type="button" class="logout-btn">Logout</button>
        </div>
    </div>
</header>

<main>
    <!-- LEFT: Add bookmark -->
    <div class="column-left">
        <div class="card">
            <h2>Add Music Bookmark</h2>
            <p>Save songs, album pages, artist pages, and streaming links for later.</p>

            <form id="addForm" style="width:100%; display:flex; flex-direction:column; gap:8px;">
                <input type="text" id="title" placeholder="Song title (required)">
                <input type="text" id="artist" placeholder="Artist (required)" required>
                <input type="url" id="url" placeholder="https://open.spotify.com/track/..." required>
                <textarea id="notes" placeholder="Notes (optional, e.g., great for road trips)" rows="2"></textarea>
                
                <!-- NOTE: File uploads (like 'image' below) are complex and require cloud storage (not Firestore) 
                     for production apps, so we will focus on text data persistence here. -->
                <label for="image" style="font-size:13px; opacity:0.8; margin-top: 6px; color: yellow;">Image upload is not functional in this version.</label>
                <input type="file" id="image" accept="image/*" disabled style="opacity: 0.5;">

                <div style="display:flex; gap:8px; justify-content:center; margin-top:4px;">
                    <button type="submit" class="btn btn-primary" id="save-btn">Save</button>
                    <button type="button" id="clearAll" class="btn btn-ghost">Clear all</button>
                </div>
            </form>

            <input type="text" id="q" placeholder="Search bookmarks..." style="margin-top:12px; width:100%; padding:12px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.4); background: rgba(255,255,255,0.1); color:#fff; outline:none; font-size:15px;">

            <div id="alert" role="status"></div>
        </div>
    </div>

    <!-- RIGHT: Bookmarked songs -->
    <div class="column-right" id="list">
        <div style="text-align: center; opacity: 0.7; margin-top: 20px;">
            Loading bookmarks...
        </div>
    </div>
</main>

<div class="small">Bookmarks are saved to your account and synced across devices when signed in.</div>

<!-- Firebase and Application Logic -->
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
    import { 
        getAuth, 
        signInAnonymously, 
        signInWithCustomToken, 
        onAuthStateChanged,
        signOut // Added signOut import
    } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
    import { 
        getFirestore, 
        collection, 
        addDoc, 
        deleteDoc, 
        doc, 
        onSnapshot, 
        query, 
        setLogLevel,
        getDocs,    // Added for handleDeleteAllBookmarks
        writeBatch  // Added for handleDeleteAllBookmarks
    } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

    setLogLevel('debug'); // Enable Firestore logging

    // --- GLOBAL VARIABLES ---
    const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
    const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
    const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

    let app;
    let auth;
    let db;
    let userId = null;
    let bookmarksCollectionRef = null;

    const listElement = document.getElementById('list');
    const addForm = document.getElementById('addForm');
    const alertDiv = document.getElementById('alert');
    const searchInput = document.getElementById('q');
    const clearAllButton = document.getElementById('clearAll');
    const authControls = document.getElementById('firebase-auth-controls'); // Get the control div

    // --- UTILITIES & UI ---

    function setAlert(message, isError = false) {
        alertDiv.textContent = message;
        alertDiv.style.color = isError ? '#ff6347' : '#00f0ff';
    }

    function clearForm() {
        addForm.reset();
        setAlert('');
        document.getElementById('title').focus();
    }

    function createBookmarkItem(bookmark) {
        const item = document.createElement('div');
        item.className = 'item';
        item.dataset.id = bookmark.id;
        
        // Placeholder for image since actual upload is disabled
        const imageUrl = `https://placehold.co/72x72/0a4bff/ffffff?text=${bookmark.title.substring(0, 1) || 'M'}`;

        item.innerHTML = `
            <img src="${imageUrl}" alt="Cover image placeholder" onerror="this.onerror=null; this.src='https://placehold.co/72x72/0a4bff/ffffff?text=M';">
            <div class="details">
                <a href="${bookmark.url}" target="_blank" rel="noopener noreferrer" title="Go to track">${bookmark.title}</a>
                <div class="tags">
                    ${bookmark.artist}
                    ${bookmark.notes ? ` &bull; ${bookmark.notes}` : ''}
                </div>
            </div>
            <div class="actions">
                <button data-id="${bookmark.id}" class="btn btn-ghost btn-small delete-btn" title="Delete bookmark" style="padding: 6px 10px; font-size: 13px;">
                    Delete
                </button>
            </div>
        `;

        item.querySelector('.delete-btn').addEventListener('click', handleDeleteBookmark);

        return item;
    }

    // --- FIREBASE & FIRESTORE OPERATIONS ---

    async function handleLogout() {
        try {
            await signOut(auth);
            // Since we use anonymous sign-in, refreshing the page effectively gets a new anonymous user
            window.location.reload(); 
        } catch (error) {
            console.error("Logout failed:", error);
            setAlert("Logout failed. Please try again.", true);
        }
    }

    async function initializeFirebase() {
        if (Object.keys(firebaseConfig).length === 0) {
            setAlert("Firebase config is missing. Cannot initialize.", true);
            return;
        }

        try {
            app = initializeApp(firebaseConfig);
            auth = getAuth(app);
            db = getFirestore(app);

            // 1. Authentication
            await new Promise(resolve => {
                const unsubscribe = onAuthStateChanged(auth, async (user) => {
                    if (!user) {
                        // Sign in anonymously if no token or user is available
                        await signInAnonymously(auth);
                    }
                    // Auth state is resolved, user is now available
                    userId = auth.currentUser?.uid || crypto.randomUUID();
                    const userIdDisplay = document.getElementById('user-id-display');
                    
                    if (userIdDisplay) {
                        userIdDisplay.textContent = `ID: ${userId}`;
                    }
                    if (authControls) {
                        authControls.style.display = 'flex'; // Show the auth controls (user ID and logout button)
                    }
                    unsubscribe(); // Stop listening after initial auth
                    resolve();
                });

                if (initialAuthToken) {
                    signInWithCustomToken(auth, initialAuthToken).catch(e => {
                        console.error("Custom token sign-in failed, falling back to anonymous:", e);
                    });
                }
            });

            // 2. Set Collection Reference
            if (userId) {
                // Private data path: /artifacts/{appId}/users/{userId}/bookmarks
                const collectionPath = `artifacts/${appId}/users/${userId}/bookmarks`;
                bookmarksCollectionRef = collection(db, collectionPath);
                
                // 3. Start listening for data changes
                listenForBookmarks();
            } else {
                setAlert("Authentication failed. Cannot access bookmarks.", true);
            }

        } catch (error) {
            console.error("Firebase initialization failed:", error);
            setAlert("Failed to connect to backend service.", true);
        }
    }


    async function handleAddBookmark(event) {
        event.preventDefault();
        
        const saveButton = document.getElementById('save-btn');
        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';
        setAlert('');

        const title = document.getElementById('title').value.trim() || 'Untitled Track';
        const artist = document.getElementById('artist').value.trim();
        const url = document.getElementById('url').value.trim();
        const notes = document.getElementById('notes').value.trim();

        if (!artist || !url) {
            setAlert("Artist and URL are required.", true);
            saveButton.disabled = false;
            saveButton.textContent = 'Save';
            return;
        }

        try {
            const newBookmark = {
                title: title,
                artist: artist,
                url: url,
                notes: notes,
                createdAt: Date.now()
            };

            await addDoc(bookmarksCollectionRef, newBookmark);
            
            setAlert('Bookmark saved successfully!');
            clearForm();

        } catch (error) {
            console.error("Error adding document: ", error);
            setAlert("Failed to save bookmark. Check console for details.", true);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Save';
        }
    }

    async function handleDeleteBookmark(event) {
        const bookmarkId = event.currentTarget.dataset.id;
        if (!bookmarkId) return;

        // Use a simple, non-blocking check since alert() is forbidden
        const confirmed = await window.confirm("Are you sure you want to delete this bookmark?");
        if (!confirmed) return;
        
        try {
            const docRef = doc(bookmarksCollectionRef, bookmarkId);
            await deleteDoc(docRef);
            setAlert(`Bookmark deleted successfully.`, false);
        } catch (error) {
            console.error("Error deleting document: ", error);
            setAlert("Failed to delete bookmark.", true);
        }
    }

    function handleDeleteAllBookmarks() {
        const confirmed = window.confirm("Are you sure you want to delete ALL your bookmarks? This cannot be undone.");
        if (!confirmed) return;
        
        setAlert('Clearing all bookmarks...', false);

        // Fetch all documents and delete them using a batch write
        getDocs(bookmarksCollectionRef).then((snapshot) => {
            // Check if db is defined before calling writeBatch
            if (!db) {
                setAlert('Database not initialized.', true);
                return;
            }
            const batch = writeBatch(db);
            snapshot.forEach((document) => {
                batch.delete(document.ref);
            });
            return batch.commit();
        })
        .then(() => {
            setAlert('All bookmarks have been cleared.', false);
            // listElement will be updated automatically by onSnapshot
        })
        .catch((error) => {
            console.error("Error clearing all documents: ", error);
            setAlert('Failed to clear bookmarks.', true);
        });
    }


    function listenForBookmarks() {
        // Query remains simple, sorting is done client-side to avoid index issues.
        const bookmarksQuery = query(bookmarksCollectionRef);
        
        // Real-time listener
        onSnapshot(bookmarksQuery, (snapshot) => {
            let bookmarks = [];
            snapshot.forEach((doc) => {
                bookmarks.push({ id: doc.id, ...doc.data() });
            });
            
            // Client-side filtering/sorting
            renderBookmarks(bookmarks);
        }, (error) => {
            console.error("Error listening to documents:", error);
            setAlert("Error loading bookmarks. Try refreshing.", true);
        });
    }

    let globalBookmarks = [];

    function renderBookmarks(bookmarks) {
        globalBookmarks = bookmarks; // Store the latest data
        
        const searchTerm = searchInput.value.toLowerCase();
        
        // 1. Filter based on search term
        const filteredBookmarks = bookmarks.filter(b => 
            b.title.toLowerCase().includes(searchTerm) ||
            b.artist.toLowerCase().includes(searchTerm) ||
            (b.notes && b.notes.toLowerCase().includes(searchTerm))
        );

        // 2. Sort by creation time (newest first)
        filteredBookmarks.sort((a, b) => b.createdAt - a.createdAt);

        listElement.innerHTML = '';

        if (filteredBookmarks.length === 0 && bookmarks.length === 0) {
            listElement.innerHTML = `
                <div style="text-align: center; opacity: 0.8; margin-top: 30px; padding: 20px;">
                    <p>You have no saved bookmarks yet.</p>
                    <p>Use the form on the left to add your first one!</p>
                </div>
            `;
        } else if (filteredBookmarks.length === 0) {
            listElement.innerHTML = `
                <div style="text-align: center; opacity: 0.8; margin-top: 30px; padding: 20px; color: #ff6347;">
                    No results found for "${searchInput.value}".
                </div>
            `;
        } else {
            filteredBookmarks.forEach(bookmark => {
                listElement.appendChild(createBookmarkItem(bookmark));
            });
        }
    }


    // --- EVENT LISTENERS & INITIALIZATION ---

    // Confirm function for actions since alert() is forbidden (now async)
    window.confirm = (message) => {
        return new Promise(resolve => {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0, 0, 0, 0.7); z-index: 9999; 
                display: flex; justify-content: center; align-items: center;
            `;
            
            const content = document.createElement('div');
            content.style.cssText = `
                background: rgba(0, 0, 0, 0.8); padding: 20px; border-radius: 10px; 
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5); max-width: 90%; 
                text-align: center; border: 1px solid rgba(255,255,255,0.2);
            `;
            content.innerHTML = `
                <p style="margin-bottom: 20px;">${message}</p>
                <button id="modal-confirm" class="btn btn-primary" style="margin-right: 10px;">Yes</button>
                <button id="modal-cancel" class="btn btn-ghost">Cancel</button>
            `;
            
            modal.appendChild(content);
            document.body.appendChild(modal);

            document.getElementById('modal-confirm').onclick = () => {
                document.body.removeChild(modal);
                resolve(true);
            };
            document.getElementById('modal-cancel').onclick = () => {
                document.body.removeChild(modal);
                resolve(false);
            };
        });
    };

    addForm.addEventListener('submit', handleAddBookmark);
    clearAllButton.addEventListener('click', handleDeleteAllBookmarks);
    document.getElementById('firebase-logout-btn').addEventListener('click', handleLogout); // Added logout listener

    searchInput.addEventListener('input', () => {
        // Re-render to apply filter instantly on search input
        renderBookmarks(globalBookmarks);
    });

    // Start the application
    initializeFirebase();

</script>

</body>
</html>