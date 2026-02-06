<div x-data="chatWidget()" x-cloak class="fixed bottom-6 right-6 z-50 flex flex-col items-end space-y-4 font-sans">
    
    <!-- Chat Window -->
    <div x-show="isOpen" style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-blue-100 overflow-hidden flex flex-col h-[500px]">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-4 flex justify-between items-center shadow-md">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-blue-600 rounded-full"></span>
                </div>
                <div>
                    <h3 class="font-bold text-white text-lg">AsTek</h3>
                    <p class="text-blue-100 text-xs text-opacity-90">Online</p>
                </div>
            </div>
            <button @click="toggleChat" class="text-white/80 hover:text-white hover:bg-white/10 p-1.5 rounded-full transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Chat Body -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 scroll-smooth">
            <!-- Messages will be injected here via Alpine/JS -->
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.isUser ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.isUser ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white text-gray-800 border border-gray-100 rounded-bl-none shadow-sm'"
                         class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed relative group">
                        <p x-html="msg.text"></p>
                        <span class="text-[10px] opacity-70 mt-1 block w-full text-right" x-text="msg.time"></span>
                    </div>
                </div>
            </template>
            
            <!-- Typing Indicator -->
            <div x-show="isTyping" class="flex justify-start animate-pulse">
                <div class="bg-white border border-gray-100 rounded-2xl rounded-bl-none px-4 py-3 shadow-sm flex space-x-1 items-center">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce delay-75"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce delay-150"></div>
                </div>
            </div>
            
            <!-- Bottom Anchor -->
            <div id="chat-bottom"></div>
        </div>

        <!-- Actions / Input -->
        <div class="p-3 bg-white border-t border-gray-100">
            <div x-show="showOptions" class="grid grid-cols-1 gap-2 mb-2">
                <button @click="handleOption('jam')" class="text-left px-4 py-3 bg-blue-50 text-blue-700 text-sm font-medium rounded-xl hover:bg-blue-100 transition-colors flex items-center space-x-2 group border border-blue-100">
                    <span class="group-hover:scale-110 transition-transform">🕒</span>
                    <span>Jam Operasional</span>
                </button>
                <button @click="handleOption('lacak')" class="text-left px-4 py-3 bg-blue-50 text-blue-700 text-sm font-medium rounded-xl hover:bg-blue-100 transition-colors flex items-center space-x-2 group border border-blue-100">
                    <span class="group-hover:scale-110 transition-transform">📦</span>
                    <span>Lacak Pesanan Saya</span>
                </button>
                <button @click="handleOption('konsul')" class="text-left px-4 py-3 bg-green-50 text-green-700 text-sm font-medium rounded-xl hover:bg-green-100 transition-colors flex items-center space-x-2 group border border-green-100">
                    <span class="group-hover:scale-110 transition-transform">👨‍⚕️</span>
                    <span>Konsultasi Obat</span>
                </button>
            </div>
            
            <div x-show="!showOptions" class="text-center pt-2">
                 <button @click="resetOptions" class="text-xs text-gray-500 hover:text-blue-600 underline">
                    Tampilkan Menu Utama
                 </button>
            </div>
        </div>
    </div>

    <!-- Floating Button (Toggler) -->
    <button @click="toggleChat" 
            :class="isOpen ? 'rotate-90 scale-0 opacity-0' : 'rotate-0 scale-100 opacity-100'"
            class="transform transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-110 bg-gradient-to-r from-blue-600 to-blue-500 w-14 h-14 rounded-full flex items-center justify-center text-white focus:outline-none focus:ring-4 focus:ring-blue-300">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        
        <!-- Badge -->
        <span class="absolute -top-1 -right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-[10px] text-white items-center justify-center">1</span>
        </span>
    </button>
</div>

<script>
    function chatWidget() {
        return {
            isOpen: false,
            isTyping: false,
            showOptions: true,
            messages: [],
            
            init() {
                // Initialize with welcome message if empty
                if (this.messages.length === 0) {
                    this.addBotMessage("👋 Halo! Selamat datang di Apotek Sehat.<br>Ada yang bisa saya bantu hari ini?");
                }
            },

            toggleChat() {
                this.isOpen = !this.isOpen;
                if (this.isOpen) {
                    this.scrollToBottom();
                }
            },

            addBotMessage(text) {
                this.isTyping = true;
                this.scrollToBottom();
                
                setTimeout(() => {
                    this.isTyping = false;
                    this.messages.push({
                        text: text,
                        isUser: false,
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    });
                    this.scrollToBottom();
                }, 800); // Fake typing delay
            },

            addUserMessage(text) {
                this.messages.push({
                    text: text,
                    isUser: true,
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                });
                this.scrollToBottom();
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const container = document.getElementById('chat-messages');
                    container.scrollTop = container.scrollHeight;
                });
            },

            resetOptions() {
                this.showOptions = true;
                this.addBotMessage("Silakan pilih menu di bawah ini:");
            },

            handleOption(type) {
                this.showOptions = false;

                if (type === 'jam') {
                    this.addUserMessage("🕒 Jam operasional apotek?");
                    this.addBotMessage("Kami buka setiap hari:<br><b>Senin - Minggu</b><br>Pukul 08.00 - 22.00 WIB.");
                } 
                else if (type === 'lacak') {
                    this.addUserMessage("📦 Saya mau lacak pesanan.");
                    this.addBotMessage("Anda dapat melihat status pesanan di halaman <b>Riwayat Pesanan</b>.<br><br><a href='{{ route('pelanggan.orders.index') }}' class='text-blue-600 underline font-medium'>Klik Disini untuk Cek Pesanan</a>");
                } 
                else if (type === 'konsul') {
                    this.addUserMessage("👨‍⚕️ Saya ingin konsultasi obat.");
                    this.addBotMessage("Baik, Anda akan terhubung langsung dengan Apoteker kami via WhatsApp untuk konsultasi lebih detail.");
                    
                    setTimeout(() => {
                        window.open("https://wa.me/6281234567890?text=Halo%20Apoteker,%20saya%20ingin%20konsultasi%20obat...", "_blank");
                    }, 2000);
                }
            }
        }
    }
</script>
