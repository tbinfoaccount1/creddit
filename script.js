let key = "0"; // De ingevoerde sleutel

function encrypt(message, key) {
    let message_binary = new TextEncoder().encode(message);
    let key_binary = new TextEncoder().encode(key);
    let encrypted = [];

    // Encrypt met XOR
    for (let i = 0; i < message_binary.length; i++) {
        if (i === 0) {
            encrypted.push(message_binary[i]);
        } else {
            encrypted.push(message_binary[i] ^ key_binary[(i - 1) % key_binary.length]);
        }
    }

    // Return encrypted message as hex string
    return encrypted
        .map(byte => byte.toString(16).padStart(2, "0"))
        .join("");
}

function decrypt(encrypted_hex, key) {
    if (encrypted_hex.length % 2 !== 0) {
        throw new Error("Ongeldige versleutelde hexstring.");
    }
    if (!/^[0-9a-fA-F]*$/.test(encrypted_hex)) {
        throw new Error("Ongeldige versleutelde hexstring.");
    }

    let key_binary = new TextEncoder().encode(key);
    let decrypted = [];

    // Decypher met XOR
    for (let i = 0; i < encrypted_hex.length; i += 2) {
        let byte = parseInt(encrypted_hex.substr(i, 2), 16);
        if (Number.isNaN(byte)) {
            throw new Error("Ongeldige versleutelde hexstring.");
        }

        let messageIndex = i / 2;
        if (messageIndex === 0) {
            decrypted.push(byte);
        } else {
            decrypted.push(byte ^ key_binary[(messageIndex - 1) % key_binary.length]);
        }
    }

    // Terug als string
    return String.fromCharCode(...decrypted);
}

async function send_chat(username, message_to_send) {
    const response = await fetch("send_chat.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            name: username,
            message: message_to_send
        })
    })
    const data = await response.json();
    if (!response.ok || !data.success) {
        throw new Error(data.error || "Bericht versturen is mislukt.");
    }
    return data;
}

async function fetch_chat(){
    const response = await fetch("fetch_chat.php", {
        method: "POST"
    })
    const data = await response.json();
    if (!response.ok || !data.success) {
        throw new Error(data.error || "Chatgeschiedenis ophalen is mislukt.");
    }
    return data;
}

async function update_chat_history() {
    const historyElement = document.getElementById("chat-history");
    const statusElement = document.getElementById("chat-status");

    try {
        const data = await fetch_chat();
        if (!Array.isArray(data.history)) {
            throw new Error("Ongeldige chatgeschiedenis ontvangen.");
        }

        const fragment = document.createDocumentFragment();
        if (data.history.length === 0) {
            const placeholder = document.createElement("p");
            placeholder.className = "chat-placeholder";
            placeholder.textContent = "Er zijn nog geen berichten.";
            fragment.appendChild(placeholder);
        }

        for (const message of data.history) {
            if (
                typeof message.username !== "string"
                || typeof message.message !== "string"
            ) {
                throw new Error("Een chatbericht heeft een ongeldig formaat.");
            }

            const messageElement = document.createElement("article");
            messageElement.className = "chat-message";

            const textElement = document.createElement("p");
            textElement.textContent =
                `${decrypt(message.username, key)}: ${decrypt(message.message, key)}`;

            messageElement.appendChild(textElement);
            fragment.appendChild(messageElement);
        }

        historyElement.replaceChildren(fragment);
        historyElement.scrollTop = historyElement.scrollHeight;
        statusElement.textContent = "";
    } catch (error) {
        statusElement.textContent = `Chatgeschiedenis kon niet worden geladen: ${error.message}`;
    }
}

async function set_key(){
    const input = document.getElementById("key-input");
    const statusElement = document.getElementById("key-status");

    if (input.value === "") {
        statusElement.textContent = "Vul eerst een sleutel in.";
        input.focus();
        return;
    }

    key = input.value;
    statusElement.textContent = "Sleutel ingesteld.";
    await update_chat_history();
}

async function get_username(){
    let username = 'Gebruikersnaam niet gevonden';

    const response = await fetch("get_current_username.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            hier_moet_iets_staan_volgens_mij_dus_stuur_maar_null: null
        })
    });
    const data = await response.json();
    if (!response.ok || !data.username) {
        throw new Error("Gebruikersnaam kon niet worden opgehaald.");
    }
    username = data.username;

    return username;
}

async function send_message(){
    const input = document.getElementById("chat-input");
    const sendButton = document.getElementById("send-button");
    const statusElement = document.getElementById("send-status");
    const message = input.value;

    if (message === "") {
        return;
    }

    if (!key) {
        statusElement.textContent = "Stel eerst een sleutel in!";
        document.getElementById("key-input").focus();
        return;
    }

    sendButton.disabled = true;
    statusElement.textContent = "Bericht wordt verstuurd...";
    try {
        let username = await get_username();
        if (!username) {
            throw new Error("Gebruikersnaam niet gevonden.");
        }

        username = encrypt(username, key);
        const encrypted_message = encrypt(message, key);
        await send_chat(username, encrypted_message);
        input.value = "";
        await update_chat_history();
        statusElement.textContent = "Bericht verzonden.";
    } catch (error) {
        statusElement.textContent = `Bericht kon niet worden verstuurd: ${error.message}`;
    } finally {
        sendButton.disabled = false;
        input.focus();
    }
}

async function get_user_data(username){
    let social_creddit=0;
    let created_at = null;

    const response = await fetch("get_user_data.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            username: username
        })
    });
    const data = await response.json();
    if (!response.ok) {
        throw new Error("Social credit kon niet worden opgehaald.");
    }
    if (data.error){
        return data.error;
    }

    social_creddit = data.social_creddit;
    created_at = data.created_at;
    return { social_creddit, created_at };
}

async function set_social_creddit(username, amount){
    let add = get_social_creddit(username) + amount;
    const response = await fetch("set_social_creddit.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            username: username,
            amount: add
        })
    });
    const data = await response.json();
    if (!response.ok) {
        throw new Error("Social credit kon niet worden ingesteld.");
    }

    return;
}

document.getElementById("chat-form").addEventListener("submit", event => {
    event.preventDefault();
    send_message();
});
document.getElementById("refresh-button").addEventListener("click", update_chat_history);
document.getElementById("key-button").addEventListener("click", set_key);

update_chat_history();