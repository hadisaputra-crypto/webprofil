<!-- Floating AI Chat Widget -->
<div x-data="{ 
    open: false,
    inputMessage: '',
    messages: [
        { sender: 'ai', text: 'Halo! Saya NasMedia AI Assistant. 📚 Ada yang bisa saya bantu terkait penulisan, penerbitan, atau promo buku hari ini?' }
    ],
    suggestions: [
        'Bagaimana cara menerbitkan buku?',
        'Berapa biaya cetak buku?',
        'Rekomendasi buku pendidikan terlaris',
        'Lihat diskon & promo bulan ini'
    ],
    typing: false,
    sendMessage() {
        if (!this.inputMessage.trim()) return;
        const userText = this.inputMessage;
        this.messages.push({ sender: 'user', text: userText });
        this.inputMessage = '';
        this.typing = true;
        
        // Auto scroll to bottom
        this.$nextTick(() => { this.scrollToBottom(); });

        // Simulate AI Response based on queries
        setTimeout(() => {
            let aiResponse = 'Terima kasih atas pertanyaannya! Tim ahli kami siap memandu Anda secara langsung. Untuk proses lebih cepat dan konsultasi gratis naskah Anda, silakan hubungi tim editor kami via WhatsApp.';
            const lowerText = userText.toLowerCase();

            if (lowerText.includes('cara') || lowerText.includes('terbit') || lowerText.includes('nulis')) {
                aiResponse = 'Untuk menerbitkan naskah di NasMedia, caranya sangat mudah! 📑 1) Siapkan naskah Anda (minimal 50 halaman), 2) Kirimkan naskah Anda ke redaksi kami untuk direview secara gratis, 3) Pilih paket penerbitan (Editing, Desain Cover, Layout, Cetak & Pengurusan ISBN), 4) Buku siap didistribusikan! Hubungi admin untuk memulai.';
            } else if (lowerText.includes('biaya') || lowerText.includes('harga') || lowerText.includes('cetak') || lowerText.includes('paket')) {
                aiResponse = 'Biaya penerbitan buku di NasMedia sangat terjangkau dengan kualitas premium! Kami memiliki paket Self-Publishing mulai dari Rp 1.500.000 (sudah termasuk ISBN, layout, cover profesional, dan cetak bukti buku). Hubungi WhatsApp untuk penawaran kustom sesuai budget Anda.';
            } else if (lowerText.includes('buku') || lowerText.includes('rekomendasi') || lowerText.includes('bestseller') || lowerText.includes('terlaris')) {
                aiResponse = 'Kami merekomendasikan beberapa buku best seller terbaru: \n1. **Metodologi Penelitian Modern** oleh Prof. Dr. Ahmad Suharto\n2. **Tafsir Al-Quran Kontemporer** oleh Ustadz Dr. Muhammad Ridwan\n3. **Strategi Bisnis Digital 5.0** oleh Ir. Denny Wijaya.\nAnda bisa membelinya langsung via checkout WhatsApp!';
            } else if (lowerText.includes('promo') || lowerText.includes('diskon')) {
                aiResponse = 'Kabar gembira! Bulan ini kami ada **Promo Diskon Buku Pendidikan 20%** dengan kode promo **EDU20** dan **Promo Beli 3 Gratis 1** dengan kode **BELI3FREE1**!';
            }

            this.messages.push({ sender: 'ai', text: aiResponse });
            this.typing = false;
            this.$nextTick(() => { this.scrollToBottom(); });
        }, 1200);
    },
    useSuggestion(text) {
        this.inputMessage = text;
        this.sendMessage();
    },
    scrollToBottom() {
        const container = this.$refs.chatContainer;
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }
}" class="fixed bottom-6 left-6 z-40 flex flex-col items-start">
    
    <!-- AI Chat Window -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 -translate-y-10 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-10 scale-95"
         x-cloak
         class="w-80 md:w-96 rounded-3xl shadow-2xl bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 overflow-hidden flex flex-col h-[500px]">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-800 p-5 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center border border-white/20">
                    <i class="fa-solid fa-robot text-lg text-secondary-400"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm font-outfit">NasMedia AI Bot</h4>
                    <p class="text-xs text-white/70">Smart Publishing Assistant</p>
                </div>
            </div>
            <button @click="open = false" class="text-white hover:text-slate-100">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Chat History -->
        <div ref="chatContainer" class="flex-grow p-4 overflow-y-auto space-y-4 bg-slate-50 dark:bg-dark-950" style="scrollbar-width: thin;">
            <template x-for="(msg, index) in messages" :key="index">
                <div class="flex" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[80%] p-3.5 rounded-2xl text-sm shadow-soft"
                         :class="msg.sender === 'user' 
                                 ? 'bg-primary-600 text-white rounded-tr-none' 
                                 : 'bg-white dark:bg-dark-900 text-slate-800 dark:text-slate-200 rounded-tl-none border border-slate-100 dark:border-dark-800'">
                        <span x-html="msg.text.replace(/\n/g, '<br>')"></span>
                    </div>
                </div>
            </template>

            <!-- Typing Animation Indicator -->
            <div x-show="typing" class="flex justify-start" x-cloak>
                <div class="bg-white dark:bg-dark-900 p-3 rounded-2xl rounded-tl-none border border-slate-100 dark:border-dark-800 flex items-center space-x-1.5 shadow-soft">
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                    <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                </div>
            </div>
        </div>

        <!-- Dynamic suggestions -->
        <div x-show="messages.length === 1" class="p-3 bg-slate-50 dark:bg-dark-950 border-t border-slate-100 dark:border-dark-800 space-y-2">
            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider px-2">Pertanyaan Populer</p>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="sugg in suggestions" :key="sugg">
                    <button @click="useSuggestion(sugg)" 
                            class="text-xs bg-white dark:bg-dark-900 hover:bg-primary-50 dark:hover:bg-primary-950/20 text-primary-600 dark:text-primary-400 px-3 py-1.5 rounded-full border border-slate-200 dark:border-dark-800 transition-all font-medium">
                        <span x-text="sugg"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Input Box -->
        <form @submit.prevent="sendMessage()" class="p-3 bg-white dark:bg-dark-900 border-t border-slate-100 dark:border-dark-800 flex items-center space-x-2">
            <input type="text" 
                   x-model="inputMessage" 
                   placeholder="Tanyakan sesuatu ke AI..." 
                   class="flex-grow bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-sm px-4 py-2.5 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
            <button type="submit" 
                    class="w-10 h-10 rounded-xl bg-primary-600 hover:bg-primary-700 text-white flex items-center justify-center transition-all shadow-md">
                <i class="fa-solid fa-paper-plane text-sm"></i>
            </button>
        </form>
    </div>

    <!-- Trigger Button -->
    <div class="flex items-center space-x-2 mt-4">
        <button @click="open = !open" 
                class="w-14 h-14 rounded-full bg-primary-600 hover:bg-primary-700 text-white flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 relative z-50 cursor-pointer">
            <i class="fa-solid fa-robot text-xl" x-show="!open"></i>
            <i class="fa-solid fa-xmark text-xl" x-show="open" x-cloak></i>
        </button>
        <span x-show="!open" 
              x-transition 
              class="hidden md:inline-block px-4 py-2 bg-white dark:bg-dark-900 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-full shadow-soft border border-slate-100 dark:border-dark-800">
            Tanya AI Assistant 🤖
        </span>
    </div>
</div>
