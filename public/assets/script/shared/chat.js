document.addEventListener("DOMContentLoaded", function () {
  const chatMessages = document.getElementById("chat-messages");
  const messageInput = document.getElementById("message-input");
  const sendButton = document.getElementById("send-button");
  const userId = document.getElementById("user-id").value;
  const chatroomIdField = document.getElementById("chatroom-id");
  const emptyMessage = document.getElementById("empty-message");
  const currentChatroomName = document.getElementById("current-chatroom-name");
  const chatPersons = document.querySelectorAll(".person");

  let currentChatroomId = null;
  let chatWebSocket = null;
  const displayedMessageIds = new Set();

  // Handle chatroom selection
  chatPersons.forEach(function (person) {
    person.addEventListener("click", function () {
      const chatroomId = this.dataset.chatroomId;
      const chatroomName = this.querySelector(".chat-name").textContent;

      // Update UI state
      chatPersons.forEach((p) => p.classList.remove("active"));
      this.classList.add("active");
      currentChatroomName.textContent = chatroomName;
      chatroomIdField.value = chatroomId;
      emptyMessage.style.display = "none";

      // Enable input fields
      messageInput.disabled = false;
      sendButton.disabled = false;

      // Reset message tracking
      displayedMessageIds.clear();
      chatMessages.innerHTML = "";

      currentChatroomId = chatroomId;

      // Disconnect existing WebSocket if any
      if (chatWebSocket) {
        chatWebSocket.disconnect();
      }

      // Create new WebSocket connection
      chatWebSocket = new ChatWebSocket(chatroomId);

      // We don't need to set onmessage directly anymore
      // We'll use the custom events below
    });
  });

  // Handle send message button click
  sendButton.addEventListener("click", sendMessage);

  // Handle Enter key for sending messages
  messageInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });

  // Listen for messages loaded event from ChatWebSocket
  document.addEventListener("messagesLoaded", (event) => {
    const messages = event.detail.messages;

    // Process messages in order
    messages.forEach((msg) => {
      appendMessage(msg);
    });

    scrollToBottom();
  });

  // Listen for message sent event for immediate UI feedback
  document.addEventListener("messageSent", (event) => {
    appendMessage(event.detail);
    scrollToBottom();
  });

  function sendMessage() {
    const message = messageInput.value.trim();
    if (!message) return;

    if (chatWebSocket && chatWebSocket.connected) {
      const success = chatWebSocket.sendMessage(message);
      if (success) {
        messageInput.value = "";
      }
    } else {
      console.error("WebSocket not connected");
      // Show error message
      const errorDiv = document.createElement("div");
      errorDiv.classList.add("system-message");
      errorDiv.textContent = "Connection lost. Trying to reconnect...";
      chatMessages.appendChild(errorDiv);

      // Try to reconnect
      if (chatWebSocket) {
        chatWebSocket.connect();
      } else if (currentChatroomId) {
        chatWebSocket = new ChatWebSocket(currentChatroomId);
      }
    }
  }

  function appendMessage(message) {
    // Skip if no message content
    if (!message.content && !message.msg_content) return;

    // Get message ID if available
    const messageId = message.id || message.msg_id;

    // Skip if this message has already been displayed
    if (messageId && displayedMessageIds.has(messageId)) {
      return;
    }

    // Add this message ID to our tracker if it exists
    if (messageId) {
      displayedMessageIds.add(messageId);
    }

    const messageDiv = document.createElement("div");
    messageDiv.classList.add("message");

    // Use the correct property names based on the actual JSON structure
    // Handle both formats from WebSocket and API
    const senderId = message.sender?.id || message.sender_id;
    const messageContent = message.content || message.msg_content;

    // Determine if this is a sent or received message
    messageDiv.classList.add(senderId == userId ? "sent" : "received");

    // Format timestamp
    let timestamp;
    try {
      timestamp = new Date(
        message.timestamp || message.msg_created_at,
      ).toLocaleTimeString([], {
        hour: "2-digit",
        minute: "2-digit",
      });
    } catch (e) {
      timestamp = "now";
    }

    // Safely escape HTML content
    const messageText = messageContent ? escapeHtml(messageContent) : "";

    messageDiv.innerHTML = `
      <div class="message-content">
        <div class="message-text">${messageText}</div>
        <div class="message-time">${timestamp}</div>
      </div>
    `;

    chatMessages.appendChild(messageDiv);
    scrollToBottom();
  }

  function scrollToBottom() {
    if (chatMessages) {
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }
  }

  function escapeHtml(unsafe) {
    if (unsafe === null || unsafe === undefined) {
      return "";
    }

    // Convert to string in case it's not already a string
    unsafe = String(unsafe);

    return unsafe
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  // Add connection status indicator
  const createStatusIndicator = () => {
    const container = document.querySelector(".heading");
    if (!container) return;

    const statusIndicator = document.createElement("div");
    statusIndicator.id = "connection-status";
    statusIndicator.className = "connection-status disconnected";
    statusIndicator.innerHTML = `<span class="status-dot"></span><span class="status-text">Disconnected</span>`;
    container.appendChild(statusIndicator);

    // Update status based on WebSocket state
    setInterval(() => {
      if (chatWebSocket && chatWebSocket.connected) {
        statusIndicator.className = "connection-status connected";
        statusIndicator.querySelector(".status-text").textContent = "Connected";
      } else {
        statusIndicator.className = "connection-status disconnected";
        statusIndicator.querySelector(".status-text").textContent =
          "Disconnected";
      }
    }, 1000);
  };

  createStatusIndicator();
});
