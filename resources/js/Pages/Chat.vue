<template>
  <AuthenticatedLayout>
    <div class="flex chat-height bg-gray-50 relative">
      <!-- Mobile Nav Bar (visible on small screens) -->
      <div class="md:hidden absolute top-0 left-0 right-0 bg-white border-b border-gray-200 z-10 px-4 py-3 flex justify-between items-center shadow-sm">
        <button @click="showSidebar = true" class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
          </svg>
        </button>
        <div class="flex items-center gap-2">
          <div class="bg-emerald-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">
            {{ otherUser?.name?.charAt(0).toUpperCase() || 'C' }}
          </div>
          <div>
            <h2 class="font-semibold text-gray-800">{{ otherUser?.name || 'Select a chat' }}</h2>
          </div>
        </div>
        <div class="w-6"></div><!-- Spacer for flex justification -->
      </div>

      <!-- Chat List Sidebar (responsive) -->
      <aside :class="[
        'bg-white border-r border-gray-200 flex flex-col transition-all duration-300 z-20',
        'md:w-80 md:relative md:translate-x-0 md:shadow-none md:p-6',
        showSidebar ? 'fixed inset-0 p-6 translate-x-0' : 'fixed inset-0 p-6 -translate-x-full'
      ]">
        <!-- Mobile close button -->
        <div class="md:hidden flex justify-between items-center mb-4">
          <h3 class="text-lg font-bold text-emerald-700">Messages</h3>
          <button @click="showSidebar = false" class="p-2 rounded-full bg-gray-100 text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Sidebar Header (desktop) -->
        <h3 class="text-lg font-bold text-emerald-700 mb-4 hidden md:flex items-center gap-2">
          <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
          Your Conversations
        </h3>

        <!-- Contacts list -->
        <div class="flex-1 overflow-y-auto">
          <div v-for="contact in pageProps.contacts" :key="contact.id" @click="selectContactAndCloseSidebar(contact)"
            :class="['flex items-center gap-3 p-3 rounded-xl cursor-pointer transition-all',
              contact.id === otherUser?.id ? 'bg-emerald-50 border border-emerald-200' : 'hover:bg-gray-100']">
            <div class="bg-emerald-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-lg">
              {{ contact.name.charAt(0).toUpperCase() }}
            </div>
            <div class="flex-1">
              <div class="font-semibold text-gray-800">{{ contact.name }}</div>
              <div class="text-xs text-gray-500 truncate">{{ contact.last_message || 'No messages yet' }}</div>
            </div>
            <div v-if="contact.unread_count > 0" class="ml-2 bg-emerald-600 text-white rounded-full px-2 py-0.5 text-xs font-bold">
              {{ contact.unread_count }}
            </div>
          </div>
        </div>
      </aside>

      <!-- Chat Window -->
      <section class="flex-1 flex flex-col md:pt-0 pt-16"> <!-- Added padding-top for mobile -->
        <!-- Chat Header (desktop only) -->
        <div class="hidden md:flex items-center gap-3 bg-white border-b border-gray-200 px-6 py-4 shadow-sm">
          <div class="bg-emerald-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-lg">
            {{ otherUser?.name?.charAt(0).toUpperCase() }}
          </div>
          <div>
            <h2 class="font-semibold text-lg text-gray-800">{{ otherUser?.name }}</h2>
            <p class="text-xs text-gray-500">Active now</p>
          </div>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto px-4 md:px-6 py-4 bg-gray-50">
          <div v-if="!otherUser?.id" class="h-full flex flex-col items-center justify-center text-center p-6">
            <div class="bg-emerald-100 rounded-full p-6 mb-4">
              <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Select a conversation</h3>
            <p class="text-gray-600">Choose a contact to start messaging</p>
          </div>

          <div v-else v-for="message in messages" :key="message.id" class="mb-4 flex"
            :class="message.sender_id === loggedInUserId ? 'justify-end' : 'justify-start'">
            <div :class="[
              'max-w-[80%] md:max-w-[60%] rounded-2xl px-4 md:px-5 py-3 shadow',
              message.sender_id === loggedInUserId ? 'bg-emerald-600 text-white rounded-br-none' : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none'
            ]">
              <p class="break-words">{{ message.message }}</p>
              <p class="text-xs mt-2 text-emerald-100" v-if="message.sender_id === loggedInUserId">You • {{ formatDate(message.created_at) }}</p>
              <p class="text-xs mt-2 text-gray-400" v-else>{{ formatDate(message.created_at) }}</p>
            </div>
          </div>
        </div>

        <!-- Input Bar -->
        <div class="bg-white border-t border-gray-200 px-4 md:px-6 py-4 flex items-center gap-2 md:gap-3">
          <input v-model="newMessage" @keyup.enter="sendMessage"
            placeholder="Type a message..."
            class="flex-1 px-3 md:px-4 py-2 md:py-3 bg-gray-100 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" />
          <button @click="sendMessage"
            class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white px-4 md:px-6 py-2 md:py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02]">
            Send
          </button>
        </div>
      </section>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';

const { props: pageProps } = usePage();
const loggedInUserId = ref(pageProps.auth.user.id);
const newMessage = ref('');
const messages = ref(pageProps.messages || []);
const otherUser = ref(pageProps.otherUser);
const showSidebar = ref(false);

// Select contact from chat list
function selectContact(contact) {
  otherUser.value = contact;
  fetchMessages();
}

// Select contact and close sidebar on mobile
function selectContactAndCloseSidebar(contact) {
  selectContact(contact);
  showSidebar.value = false;
}

const fetchMessages = async () => {
  if (!otherUser.value?.id) {
    console.error('No other user ID available');
    return;
  }
  try {
    const response = await axios.get(`/api/chat/messages/${otherUser.value.id}`);
    messages.value = response.data;
    // Mark messages as read after fetching
    markMessagesAsRead();
  } catch (error) {
    console.error('Error fetching messages:', error);
  }
};

// Function to mark messages as read
const markMessagesAsRead = async () => {
  if (!otherUser.value?.id) return;
  
  // Find unread messages from the other user
  const unreadMessages = messages.value.filter(
    message => message.sender_id === otherUser.value.id && !message.read_at
  );
  
  if (unreadMessages.length === 0) return;
  
  try {
    // Send request to mark messages as read
    await axios.post('/api/chat/mark-as-read', {
      sender_id: otherUser.value.id
    });
    
    // Update the local messages as read
    messages.value = messages.value.map(message => {
      if (message.sender_id === otherUser.value.id && !message.read_at) {
        return { ...message, read_at: new Date().toISOString() };
      }
      return message;
    });
    
    console.log('Messages marked as read');
  } catch (error) {
    console.error('Error marking messages as read:', error);
  }
};

const sendMessage = async () => {
  if (newMessage.value.trim() === '' || !otherUser.value?.id) return;
  try {
    const response = await axios.post('/api/chat/', {
      receiver_id: otherUser.value.id,
      message: newMessage.value,
    });
    messages.value.push(response.data);
    newMessage.value = '';
  } catch (error) {
    console.error('Error sending message:', error);
  }
};

const formatDate = (date) => {
  return new Date(date).toLocaleString();
};

onMounted(() => {
  if (otherUser.value?.id) {
    fetchMessages();
    
    // Fetch messages interval
    const fetchInterval = setInterval(fetchMessages, 3000); // Refresh messages every 3 seconds
    
    // Mark messages as read every 5 seconds while chat is open
    const readInterval = setInterval(() => {
      if (otherUser.value?.id && document.visibilityState === 'visible') {
        markMessagesAsRead();
      }
    }, 5000);
    
    // Clean up all intervals on component unmount
    onUnmounted(() => {
      clearInterval(fetchInterval);
      clearInterval(readInterval);
    });
  }
  
  // Watch for new messages that need to be marked as read immediately
  watch(messages, () => {
    // If user is currently viewing this chat, mark new messages as read
    if (otherUser.value?.id && document.visibilityState === 'visible') {
      markMessagesAsRead();
    }
  }, { deep: true });
  
  // Watch for visibility changes (user switches tabs/windows)
  const handleVisibilityChange = () => {
    if (document.visibilityState === 'visible' && otherUser.value?.id) {
      // When user returns to tab, mark messages as read
      markMessagesAsRead();
    }
  };
  
  document.addEventListener('visibilitychange', handleVisibilityChange);
  
  // Clean up visibility change listener
  onUnmounted(() => {
    document.removeEventListener('visibilitychange', handleVisibilityChange);
  });
});
</script>

<style scoped>
/* Messenger-like chat styles */
.flex { display: flex; }
.chat-height { height: calc(100vh - 80px); }
.bg-highlight { background: #f6fef9; }
.bg-primary { background: #d1fae5; }
.bg-secondary { background: #059669; }
.bg-accent { background: #f3f4f6; }
.text-secondary { color: #059669; }
.text-dark { color: #18181b; }
.rounded-xl { border-radius: 1rem; }
.rounded-2xl { border-radius: 1.5rem; }
.shadow-lg { box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.1), 0 4px 6px -2px rgba(16, 185, 129, 0.05); }

/* Mobile responsive styles */
@media (max-width: 768px) {
  .chat-height {
    height: calc(100vh - 64px);
  }
}
</style>