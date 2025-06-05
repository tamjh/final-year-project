class ChatWebSocket {
  constructor(chatroomId) {
    this.chatroomId = chatroomId;
    this.ws = null;
    this.heartbeatInterval = null;
    this.messagePollingInterval = null;
    this.reconnectAttempts = 0;
    this.maxReconnectAttempts = 1;
    this.onMessage = null; // Callback for new messages
    this.connected = false;
    this.connect();
  }

  connect() {
    const userId = document.getElementById("user-id").value;
    const sessionId = document.getElementById("session-id").value;

    if (!userId || !sessionId) {
      console.error("Missing userId or sessionId");
      return;
    }

    // Close existing connection if any
    if (this.ws) {
      this.ws.close();
    }

    console.log(
      `Connecting to WebSocket with session ${sessionId} for chatroom ${this.chatroomId}`,
    );
    this.ws = new WebSocket(`wss://final-year-project.up.railway.app?session_id=${sessionId}`);

    this.ws.onopen = () => {
      console.log("WebSocket connection established");
      this.connected = true;
      this.reconnectAttempts = 0;

      // Send initialization data to identify user and chatroom
      this.ws.send(
        JSON.stringify({
          type: "init",
          userId: userId,
          chatroomId: this.chatroomId,
        }),
      );

      this.startHeartbeat();
      this.startMessagePolling();
    };

    this.ws.onmessage = (event) => {
      console.log("WebSocket message received:", event.data);
      try {
        const data = JSON.parse(event.data);
        if (data.error) {
          console.error("WebSocket error:", data.error);
          return;
        }

        // Handle different message types
        switch (data.type) {
          case "new_message":
            if (this.onMessage) {
              this.onMessage(data.message);
            }
            break;
          case "heartbeat_response":
            console.log("Heartbeat acknowledged");
            break;
          default:
            console.log("Unhandled message type:", data.type);
        }
      } catch (e) {
        console.error("Error parsing WebSocket message:", e);
      }
    };

    this.ws.onclose = (event) => {
      this.connected = false;
      console.log(`WebSocket connection closed: ${event.code} ${event.reason}`);
      this.stopHeartbeat();
      this.stopMessagePolling();
      this.attemptReconnect();
    };

    this.ws.onerror = (error) => {
      console.error("WebSocket error:", error);
    };
  }

  startHeartbeat() {
    this.stopHeartbeat(); // Clear existing heartbeat
    this.heartbeatInterval = setInterval(() => {
      if (this.ws && this.ws.readyState === WebSocket.OPEN) {
        console.log("Sending heartbeat");
        this.ws.send(JSON.stringify({ type: "heartbeat" }));
      }
    }, 30000); // Send heartbeat every 30 seconds
  }

  stopHeartbeat() {
    if (this.heartbeatInterval) {
      clearInterval(this.heartbeatInterval);
      this.heartbeatInterval = null;
    }
  }

  startMessagePolling() {
    this.stopMessagePolling(); // Clear existing polling
    this.loadMessages(); // Load messages immediately

    this.messagePollingInterval = setInterval(() => {
      if (this.connected) {
        // console.log("Polling for new messages");
        this.loadMessages();
      }
    }, 1500);
  }

  stopMessagePolling() {
    if (this.messagePollingInterval) {
      clearInterval(this.messagePollingInterval);
      this.messagePollingInterval = null;
    }
  }

  attemptReconnect() {
    if (this.reconnectAttempts < this.maxReconnectAttempts) {
      this.reconnectAttempts++;
      const delay = Math.min(2000 * this.reconnectAttempts, 10000); // Exponential backoff with max 10s

      console.log(
        `Attempting to reconnect (${this.reconnectAttempts}/${this.maxReconnectAttempts}) in ${delay}ms`,
      );

      setTimeout(() => {
        this.connect();
      }, delay);
    } else {
      console.error(
        "Max reconnection attempts reached. Please refresh the page.",
      );
      // Notify user that connection is permanently lost
      const chatMessages = document.getElementById("chat-messages");
      if (chatMessages) {
        const errorMsg = document.createElement("div");
        errorMsg.className = "system-message error";
        errorMsg.textContent = "Connection lost. Please refresh the page.";
        chatMessages.appendChild(errorMsg);
      }
    }
  }

  async loadMessages() {
    try {
      const role = document.getElementById("user-role").value;
      const chatroomId = this.chatroomId; // Store for closure
      // Add the chatroom ID as a query parameter to properly filter messages
      const response = await fetch(
        role === "supervisor"
          ? `/supervisor/chat/messages/${chatroomId}`
          : `/student/chat/messages/${chatroomId}`,
      );

      if (!response.ok) {
        const data = await response.json();
        throw new Error(data.error || "Failed to load messages");
      }

      const data = await response.json();
      if (data.status === "success") {
        // Filter messages to ensure only those matching current chatroom ID are processed
        const filteredMessages = data.messages.filter((msg) => {
          // Check both possible property names for chatroom ID
          console.log(msg);
          const msgChatroomId = msg.cr_id || msg.chatroom_id;
          return String(msgChatroomId) === String(chatroomId); // Use string comparison
        });

        // Dispatch event with filtered messages and include chatroom ID
        const event = new CustomEvent("messagesLoaded", {
          detail: {
            messages: filteredMessages,
            chatroomId: chatroomId,
          },
        });
        document.dispatchEvent(event);
      }
    } catch (error) {
      console.error("Error loading messages:", error);
    }
  }

  sendMessage(content) {
    if (!content || content.trim() === "") {
      return false;
    }

    // Send via WebSocket for real-time updates
    if (this.ws && this.ws.readyState === WebSocket.OPEN) {
      const message = {
        type: "chat_message",
        chatroomId: this.chatroomId,
        userId: document.getElementById("user-id").value,
        content: content,
        timestamp: new Date().toISOString(),
      };

      console.log("Sending message:", message);
      this.ws.send(JSON.stringify(message));

      // Also update UI immediately for better UX
      const event = new CustomEvent("messageSent", {
        detail: {
          sender_id: message.userId,
          content: message.content,
          timestamp: message.timestamp,
          chatroomId: this.chatroomId, // Include chatroom ID for filtering
        },
      });
      document.dispatchEvent(event);

      const role = document.getElementById("user-role").value;
      const endpoint =
        role === "supervisor"
          ? `${base_url}supervisor/chat/sendSvMessage`
          : `${base_url}student/chat/sendStuMessage`;
      console.log("Sending message to endpoint:", endpoint);

      const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
      fetch(endpoint, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
          "X-Requested-With": "XMLHttpRequest",
          "X-CSRF-TOKEN": csrfToken,
        },
        body: new URLSearchParams({
          chatroom_id: this.chatroomId,
          message: content,
        }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.newToken) {
            const csrfMetaTag = document.querySelector(
              'meta[name="csrf-token"]',
            );
            csrfMetaTag.setAttribute("content", data.newToken);
          }
          if (data.status !== "success") {
            console.error("Failed to save message:", data);
          }
        })
        .catch((error) => {
          console.error("Error saving message:", error);
        });

      return true;
    } else {
      console.error("WebSocket not connected. Cannot send message.");
      // Notify user that message couldn't be sent
      const chatMessages = document.getElementById("chat-messages");
      if (chatMessages) {
        const errorMsg = document.createElement("div");
        errorMsg.className = "system-message error";
        errorMsg.textContent = "Message could not be sent. Reconnecting...";
        chatMessages.appendChild(errorMsg);

        // Try to reconnect
        this.connect();
      }
      return false;
    }
  }

  disconnect() {
    console.log("Disconnecting WebSocket");
    this.stopHeartbeat();
    this.stopMessagePolling();

    if (this.ws) {
      // Send a clean disconnect message if possible
      if (this.ws.readyState === WebSocket.OPEN) {
        this.ws.send(
          JSON.stringify({
            type: "disconnect",
            chatroomId: this.chatroomId,
            userId: document.getElementById("user-id").value,
          }),
        );
      }

      this.ws.close();
      this.ws = null;
    }

    this.connected = false;
  }
}

// Make it available globally
window.ChatWebSocket = ChatWebSocket;

// Clean up on page unload
window.addEventListener("beforeunload", () => {
  if (window.chatWebSocket) {
    window.chatWebSocket.disconnect();
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.querySelector(".menu-toggle");
  const chatList = document.querySelector(".chat-list");

  if (menuToggle && chatList) {
    menuToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      chatList.classList.toggle("active");
      console.log(
        "Menu clicked, chat list visibility:",
        chatList.classList.contains("active"),
      );
    });

    const chatPersons = document.querySelectorAll(".person");
    chatPersons.forEach((person) => {
      person.addEventListener("click", () => {
        if (window.innerWidth <= 768) {
          chatList.classList.remove("active");
        }
      });
    });

    // 点击其他区域时关闭菜单
    document.addEventListener("click", (e) => {
      if (!chatList.contains(e.target) && !menuToggle.contains(e.target)) {
        chatList.classList.remove("active");
      }
    });
  }
});
