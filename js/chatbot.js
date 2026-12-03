const chatW = document.getElementById("chatbot-window"), 
      chatT = document.getElementById("chatbot-toggle"), 
      msgD = document.getElementById("chat-messages"), 
      actD = document.getElementById("chat-actions"), 
      chatInput = document.getElementById("chat-input"), 
      sendChat = document.getElementById("send-chat");

let chatSessionId = sessionStorage.getItem('chatSessionId');
if (!chatSessionId) {
    chatSessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    sessionStorage.setItem('chatSessionId', chatSessionId);
}

// Function to send chat history to backend
async function sendChatHistoryToBackend(userMessage, botResponse) {
    try {
        await fetch('/api/api_chatbot.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                action: 'save_chat_history',
                session_id: chatSessionId,
                pesan_user: userMessage,
                balasan_bot: botResponse
            })
        });
    } catch (error) {
        console.error('Error saving chat history:', error);
    }
}


const kb = {
    "start": { 
        msg: "Halo! Selamat datang di Mekarin Assistant. Saya siap membantu Anda. Silakan pilih layanan yang Anda butuhkan:", 
        options: [ 
            {text:"💎 Paket Internet", next:"paket"}, 
            {text:"📹 Solusi CCTV & IT", next:"solusi"}, 
            {text:"📍 Cek Jangkauan", next:"cek_area"}, 
            {text:"🛠 Gangguan", next:"gangguan"}, 
            {text:"💳 Pembayaran", next:"pembayaran"},
            {text:"⏰ Jam Operasional", next:"jam_op"}
        ] 
    },
    "salam": { msg: "Om swastiastu 🙏 Ada yang bisa Mekarin bantu?", options: [{text:"Tentu", next:"start"}] },
    "harga": { msg: "Untuk info harga paket, silakan cek bagian Paket Internet ya! Di sana ada detail paket residensial dan bisnis.", options: [{text:"Lihat Paket", next:"paket"}, {text:"Kembali ke Awal", next:"start"}] },
    "promo": { msg: "Saat ini ada promo spesial! Untuk info lebih lanjut, bisa langsung klik tautan ini:", options: [{text:"Lihat Promo", url:"https://wa.me/6281912616716?text=Halo%2C%20saya%20tertarik%20dengan%20promo%20Mekarin%20Akses!"}, {text:"Kembali", next:"start"}] },
    "teknis": { msg: "Mohon maaf atas ketidaknyamanannya. Untuk keluhan teknis seperti ngelag, RTO, lampu LOS merah, atau tidak konek, silakan hubungi tim teknis kami via WhatsApp di +62 819-1261-6716 (layanan 24/7).", options: [{text:"Hubungi Teknis", url:"https://wa.me/6281912616716?text=Halo%2C%20saya%20mengalami%20gangguan%20internet."}, {text:"Kembali", next:"start"}] },
    "lokasi_denpasar": { msg: "Kami melayani area Denpasar dan sekitarnya. Untuk cek coverage lebih spesifik, silakan ketik alamat lengkap Anda.", options: [{text:"Cek Coverage", next:"cek_area"}, {text:"Kembali", next:"start"}] },
    "gaming_info": { msg: "Untuk pengalaman gaming terbaik, kami merekomendasikan paket dengan minimal 50 Mbps. Mekarin Akses memiliki routing yang dioptimalkan untuk server game populer, sehingga ping tetap stabil dan rendah.", options: [{text:"Lihat Paket Gaming", next:"gaming"}, {text:"Kembali", next:"start"}] },
    "streaming_info": { msg: "Nikmati streaming lancar tanpa buffering! Untuk 4K, rekomendasi kami paket 200 Mbps ke atas (Business Pro / Enterprise Dedicated). Jika Full HD, paket 50 Mbps sudah sangat mencukupi.", options: [{text:"Lihat Paket Streaming", next:"streaming"}, {text:"Kembali", next:"start"}] },
    "survey": { msg: "Untuk pengajuan survey area atau lokasi baru, mohon infokan alamat lengkap dan nomor kontak yang bisa dihubungi agar tim kami bisa menjadwalkan kunjungan.", options: [{text:"Minta Survey", url:"https://wa.me/6281912616716?text=Halo%2C%20saya%20ingin%20mengajukan%20survey%20area."}, {text:"Kembali", next:"start"}] },
    "fup": { msg: "Mekarin Akses menyediakan internet Fiber Optic murni tanpa kuota (Unlimited) dan tanpa FUP (Fair Usage Policy). Anda bisa menikmati internet sepuasnya tanpa khawatir kecepatan turun.", options: [{text:"Lihat Paket", next:"paket"}, {text:"Kembali", next:"start"}] },
    "biaya_instalasi": { msg: "Biaya instalasi atau OTC (One-Time Charge) akan diinformasikan setelah pengecekan teknis di lokasi. Biaya ini mencakup pemasangan perangkat dan penarikan kabel.", options: [{text:"Daftar Sekarang", next:"registrasi"}, {text:"Kembali", next:"start"}] },
    "peminjaman_perangkat": { msg: "Perangkat ONT/modem dipinjamkan selama berlangganan dan menjadi hak milik Mekarin Akses. Anda tidak perlu membeli perangkat tambahan.", options: [{text:"Syarat & Ketentuan", next:"registrasi"}, {text:"Kembali", next:"start"}] },
    "syarat_daftar": { msg: "Syarat pendaftaran cukup mudah: FC KTP/KITAS, nomor WhatsApp aktif, dan alamat email. Proses pendaftaran bisa dibantu secara online.", options: [{text:"Daftar Online", next:"registrasi"}, {text:"Kembali", next:"start"}] },
    "los_merah": { msg: "Jika lampu LOS (Loss of Signal) di ONT Anda berwarna merah, artinya ada gangguan pada jaringan Fiber Optic. Mohon segera hubungi tim teknis kami via WhatsApp di +62 819-1261-6716 agar bisa segera ditangani.", options: [{text:"Hubungi Teknis", url:"https://wa.me/6281912616716?text=Halo%2C%20lampu%20LOS%20saya%20merah."}, {text:"Kembali", next:"start"}] },
    "pembayaran_qris": { msg: "Kami menerima pembayaran melalui berbagai metode, termasuk QRIS, Virtual Account (VA), dan minimarket (Indomaret/Alfamart).", options: [{text:"Cara Pembayaran", url:"https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%2C%20saya%20ingin%20konfirmasi%20pembayaran%20tagihan."}, {text:"Kembali", next:"start"}] },
    "relokasi": { msg: "Jika Anda ingin pindah alamat atau relokasi layanan, mohon informasikan alamat baru Anda. Kami akan cek ketersediaan jaringan dan membantu proses pemindahan perangkat.", options: [{text:"Ajukan Relokasi", url:"https://wa.me/6281912616716?text=Halo%2C%20saya%20ingin%20relokasi%20layanan."}, {text:"Kembali", next:"start"}] },
    "kantor": { msg: "Kantor pusat Mekarin Akses berlokasi di Jl. Teuku Umar Barat No.18, Denpasar Barat, Bali. Jam operasional Senin - Sabtu: 08.00 - 17.00 WITA | Support Teknis & NOC: 24/7.", options: [{text:"Lihat Peta", url:"kontak.php"}, {text:"Kembali", next:"start"}] },
    "paket": { 
        msg: "Kami menyediakan internet Fiber Optic murni tanpa kuota (Unlimited):", 
        options: [ 
            {text:"🏠 Residensial", next:"res"}, 
            {text:"🏢 Bisnis/Dedicated", next:"biz"}, 
            {text:"🎁 Promo", url:"https://wa.me/6281912616716?text=Halo%2C%20saya%20tertarik%20dengan%20promo%20Mekarin%20Akses!"},
            {text:"✅ Daftar Sekarang", next:"registrasi"},
            {text:"⬅ Kembali", next:"start"} 
        ] 
    },
    "res": { 
        msg: "Paket Residensial (Home):\n- 50 Mbps: Home Starter\n- 200 Mbps: Business Pro\n- 300 Mbps: Enterprise Dedicated\n\nBerapa jumlah pengguna di rumah?", 
        options: [ 
            {text:"👤 1-3 Orang", next:"res_50"}, 
            {text:"👨‍👩‍👧‍👦 4-8 Orang", next:"res_200"}, 
            {text:"🏠 >8 Orang", next:"res_300"},
            {text:"🎮 Gaming/Streaming", next:"res_special"},
            {text:"⬅ Kembali", next:"paket"} 
        ] 
    },
    "res_50": { msg: "Rekomendasi: Paket 50 Mbps (Home Starter). Cocok untuk keluarga, WFH, dan streaming HD.", options: [{text:"✅ Daftar", next:"registrasi"}, {text:"⬅ Kembali", next: "res"}] },
    "res_200": { msg: "Rekomendasi: Paket 200 Mbps (Business Pro). Ideal untuk kantor, kafe, villa, gaming & streaming 4K multi-perangkat.", options: [{text:"✅ Daftar", next:"registrasi"}, {text:"⬅ Kembali", next: "res"}] },
    "res_300": { msg: "Rekomendasi: Paket 300 Mbps (Enterprise Dedicated). Koneksi ultra-cepat dan prioritas routing untuk perusahaan & operasional kritikal.", options: [{text:"✅ Daftar", next:"registrasi"}, {text:"⬅ Kembali", next: "res"}] },
    "res_special": { 
        msg: "Untuk kebutuhan khusus:", 
        options: [
            {text:"🎮 Untuk Gaming", next:"gaming"},
            {text:"🎬 Untuk Streaming", next:"streaming"},
            {text:"⬅ Kembali", next:"res"}
        ]
    },
    "gaming": { msg: "Untuk gaming, kami merekomendasikan minimal 50 Mbps agar ping tetap stabil dan rendah. Mekarin menggunakan routing optimasi ke server game populer.", options: [{text:"✅ Daftar 50 Mbps", next:"registrasi"}, {text:"⬅ Kembali", next: "res_special"}] },
    "streaming": { msg: "Streaming 4K lancar dengan paket 200 Mbps ke atas (Business Pro / Enterprise Dedicated). Untuk Full HD, paket 50 Mbps sudah sangat cukup.", options: [{text:"✅ Daftar", next:"registrasi"}, {text:"⬅ Kembali", next: "res_special"}] }
};

Object.assign(kb, {
    "biz": { 
        msg: "Paket Business & Dedicated:\n- Bandwidth Simetris 1:1\n- SLA 99.5%\n- IP Statis\nJenis usaha Anda?", 
        options: [ 
            {text:"🏪 UMKM/Cafe", next:"biz_umkm"}, 
            {text:"🏢 Kantor/PT", next:"biz_corp"}, 
            {text:"🚀 Dedicated 1:1", next:"dedicated"},
            {text:"⬅ Kembali", next:"paket"} 
        ] 
    },
    "biz_umkm": { msg: "Untuk UMKM/Cafe, kami sarankan paket 200 Mbps (Business Pro) untuk operasional kasir dan WiFi pengunjung.", options: [{text:"📞 Hubungi Sales", next:"admin"}, {text:"⬅ Kembali", next:"biz"}] },
    "biz_corp": { msg: "Untuk Korporasi, kami menyediakan layanan Dedicated Bandwidth dengan support prioritas dan jaminan koneksi.", options: [{text:"📞 Hubungi Sales", next:"admin"}, {text:"⬅ Kembali", next:"biz"}] },
    "dedicated": { msg: "Layanan Leased Line / Dedicated Internet 1:1. Full Simetris tanpa bagi dengan user lain. Cocok untuk Hotel, Villa, dan Data Center.", options: [{text:"📞 Request Proposal", next:"admin"}, {text:"⬅ Kembali", next:"biz"}] },
    "promo": { msg: "🔥 PROMO BULAN INI: Diskon Instalasi 50% untuk area tertentu! Cek sekarang sebelum berakhir.", options: [{text:"📍 Cek Area", next:"cek_area"}, {text: "⬅ Kembali", next:"paket"}] },
    "solusi": { 
        msg: "Solusi IT kami mencakup:\n- AI Smart CCTV (Online 24 jam)\n- Maintenance Jaringan Kantor\n- Instalasi WiFi Mesh", 
        options: [ 
            {text:"📹 Info CCTV", next:"cctv"}, 
            {text:"🛠 IT Managed", next:"managed"}, 
            {text:"⬅ Kembali", next:"start"} 
        ] 
    },
    "cek_area": { 
        msg: "Silakan masukkan alamat lengkap atau kirim link Google Maps lokasi Anda untuk pengecekan jangkauan.", 
        options: [ 
            {text:"🔍 Cek Coverage", action:"coverage_prompt"},
            {text:"📋 Form Survey", next:"survey"},
            {text:"⬅ Kembali", next:"start"} 
        ] 
    },
    "survey": { msg: "Anda dapat mengajukan survey lokasi gratis. Teknisi kami akan datang mengecek jalur tiang terdekat.", options: [{text:"💬 Jadwalkan Survey", next:"admin"}] },
    "jam_op": { msg: "Jam Operasional:\nSenin - Sabtu: 08.00 - 17.00 WITA\nSupport Teknis & NOC: 24/7", options: [{text:"⬅ Kembali", next:"start"}] }
});

Object.assign(kb, {
    "cctv": { msg: "Paket CCTV mulai dari 2 Kamera hingga 32 Kamera. Bisa pantau via HP dari mana saja, aman dan terpercaya.", options: [ {text:"📞 Tanya Detail", next:"admin"}, {text:"⬅ Kembali", next:"solusi"} ] },
    "managed": { msg: "Layanan maintenance rutin dan troubleshooting jaringan untuk memastikan bisnis Anda tetap online tanpa kendala.", options: [ {text:"📞 Konsultasi IT", next:"admin"}, {text:"⬅ Kembali", next:"solusi"} ] },
    "layanan": {
        msg: "Kami menyediakan berbagai jenis layanan. Anda bisa memilih layanan yang sesuai dengan kebutuhan Anda.",
        options: [
            {text:"🏠 Internet Rumah", next:"res"},
            {text:"🏢 Internet Bisnis", next:"biz"},
            {text:"📹 Solusi CCTV", next:"cctv"},
            {text:"🛠 IT Managed Service", next:"managed"},
            {text:"⬅ Kembali", next:"start"}
        ]
    },
    "gangguan": { 
        msg: "Ada kendala teknis? Pilih jenis gangguan:", 
        options: [ 
            {text:"🔴 LOS Merah", next:"los"}, 
            {text:"🐢 Lambat/Lemot", next:"lemot"}, 
            {text:"🛠 Panggil Teknisi", next:"admin"},
            {text:"⬅ Kembali", next:"start"} 
        ] 
    },
    "los": { msg: "Lampu LOS merah berarti kabel putus atau tertekuk. Mohon jangan tarik kabel, segera hubungi admin untuk perbaikan.", options: [{text:"💬 Hubungi Admin", next:"admin"}] },
    "lemot": { msg: "Coba restart modem (cabut power 30 detik). Jika masih lambat, mungkin ada gangguan massal atau penggunaan perangkat berlebih.", options: [{text:"💬 Cek Gangguan", next:"admin"}] },
    "pembayaran": { msg: "Metode Pembayaran:\n1. Transfer Bank (BCA, Mandiri, BNI)\n2. Alfamart/Indomaret\n3. QRIS (Dana/OVO/Gopay)\n\nHarap simpan bukti bayar.", options: [ {text:"💳 Konfirmasi Bayar", next:"admin"}, {text:"⬅ Kembali", next:"start"}] },
    "registrasi": { 
        msg: "Senang Anda tertarik pasang WiFi baru! Untuk pendaftaran awal, kami hanya memerlukan foto KTP dan share lokasi. Silakan pilih layanan atau paket yang Anda inginkan:", 
        options: [ 
            {text: "📦 LIHAT PAKET INTERNET", next: "paket"},
            {text: "🏢 JENIS LAYANAN (RUMAH / BISNIS / CCTV)", next: "layanan"},
            {text: "📍 CEK JANGKAUAN AREA", next: "cek_area"},
            {text: "💬 DAFTAR SEKARANG (WHATSAPP)", url: "https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%2C%20saya%20ingin%20pasang%20WiFi%20baru."},
            {text: "⬅️ KEMBALI KE AWAL", next: "start"}
        ] 
    },
    "admin": { msg: "Anda akan diarahkan ke WhatsApp VIP Support kami untuk bantuan lebih lanjut.", options: [ {text:"💬 Buka WhatsApp", url:"https://wa.me/6281912616716"}, {text:"🔄 Restart Chat", next:"start"} ] },
    "fallback": { msg: "Maaf, saya tidak mengerti pertanyaan tersebut. Silakan pilih menu di bawah atau ketik kata kunci lain.", options: [ {text:"🏠 Menu Utama", next:"start"}, {text:"👨‍💼 Hubungi Admin", next:"admin"} ] }
});

const keywordsKB = [ 
    { keys: ["rusak", "mati", "gangguan", "lambat", "lemot", "trouble", "los", "merah", "ngelag", "rto", "lampu merah", "ga konek", "gabisa", "ga bisa", "gak bisa", "nggak bisa", "tak bisa", "tidak bisa", "bermasalah", "kendala", "mati total", "tidak jalan", "ga jalan", "gak jalan"], target: "teknis" }, 
    { keys: ["daftar", "pasang", "registrasi", "langganan", "baru", "mau pasang"], target: "registrasi" }, 
    { keys: ["halo", "hai", "pagi", "siang", "sore", "malam", "permisi", "menu", "om swastiastu", "min"], target: "salam" }, 
    { keys: ["harga", "paket", "biaya", "tarif", "speed", "kecepatan", "mbps", "berapaan", "pricelist", "perbulan", "berlangganan"], target: "harga" }, 
    { keys: ["tagihan", "bayar", "pembayaran", "transfer", "invoice", "qris", "va", "minimarket"], target: "pembayaran_qris" }, 
    { keys: ["admin", "cs", "wa", "whatsapp", "bantuan", "kontak"], target: "admin" },
    { keys: ["lokasi", "area", "jangkauan", "coverage", "bisa pasang", "cek", "denpasar", "pemogan", "sesetan", "sanur", "odp"], target: "lokasi_denpasar" },
    { keys: ["promo", "diskon", "murah", "potongan"], target: "promo" },
    { keys: ["jam", "buka", "tutup", "operasional", "kapan"], target: "jam_op" },
    { keys: ["game", "gaming", "ml", "pubg", "valorant"], target: "gaming_info" },
    { keys: ["nonton", "streaming", "netflix", "youtube", "film"], target: "streaming_info" },
    { keys: ["survey", "lapangan", "tiang"], target: "survey" },
    { keys: ["fup", "kuota", "unlimited"], target: "fup" },
    { keys: ["instalasi", "otc"], target: "biaya_instalasi" },
    { keys: ["ont", "modem", "perangkat"], target: "peminjaman_perangkat" },
    { keys: ["syarat", "ktp", "kitas"], target: "syarat_daftar" },
    { keys: ["los merah"], target: "los_merah" },
    { keys: ["relokasi", "pindah alamat"], target: "relokasi" },
    { keys: ["alamat kantor", "kantor pusat"], target: "kantor" }
];

function addBotMsg(t) { 
    const d = document.createElement("div"); 
    d.className = "bg-white/5 p-4 rounded-3xl rounded-tl-none self-start border border-white/5 animate__animated animate__fadeInUp"; 
    d.innerHTML = `<span class="text-gold-500 font-black block text-[11px] mb-1 tracking-widest uppercase italic">Assistant</span> ${t.replace(/\n/g, "<br>")}`; 
    msgD.appendChild(d); 
    msgD.scrollTop = msgD.scrollHeight; 
}

function addUserMsg(t) { 
    const d = document.createElement("div"); 
    d.className = "bg-gold-500 text-purple-950 p-4 rounded-3xl rounded-tr-none self-end font-bold animate__animated animate__fadeInUp"; 
    d.innerText = t; 
    msgD.appendChild(d); 
    msgD.scrollTop = msgD.scrollHeight; 
}

function loadOptions(s) { 
    actD.innerHTML = ""; 
    const state = kb[s] || kb["fallback"]; 
    if (!state || !state.options) return;
    state.options.forEach(o => { 
        const b = document.createElement("button"); 
        b.className = "p-3 glass rounded-xl text-[12px] font-bold uppercase tracking-wider hover:bg-gold-500 hover:text-purple-950 transition text-center border border-white/10"; 
        b.innerText = o.text; 
        b.onclick = () => { 
            if(o.url) window.open(o.url,"_blank"); 
            else if (o.action === "coverage_prompt"){
                const userMsgText = o.text;
                addUserMsg(userMsgText);
                setTimeout(() =>{
                    const botMsgText = "Silakan ketik nama daerah atau jalan Anda untuk mengecek coverage.";
                    addBotMsg(botMsgText);
                    sendChatHistoryToBackend(userMsgText, botMsgText);
                }, 500);
            }
            else { 
                const userMsgText = o.text;
                addUserMsg(userMsgText); 
                setTimeout(() => { 
                    const botMsgText = kb[o.next].msg;
                    addBotMsg(botMsgText); 
                    loadOptions(o.next); 
                    sendChatHistoryToBackend(userMsgText, botMsgText);
                }, 600); 
            } 
        }; 
        actD.appendChild(b); 
    }); 
}

chatT.onclick = () => { 
    chatW.classList.toggle("hidden"); 
    if(msgD.children.length === 0) { 
        const botMsgText = kb["start"].msg;
        addBotMsg(botMsgText); 
        loadOptions("start"); 
        sendChatHistoryToBackend("User initiated chat", botMsgText);
    } 
};

function handleUserInput() { 
    const input = chatInput.value.trim(); 
    if (!input) return; 
    
    addUserMsg(input); 
    chatInput.value = ""; 
    
    setTimeout(async () => { 
        let botResponseText = "";
        // First, check for quick options (e.g., coverage prompt)
        const addressRegex = /\b(jalan|jl\.?|desa|kecamatan|gg\.?|gang|perum|banjar|br\.?)\b/i;
        if (input.length > 3 && addressRegex.test(input)) {
            botResponseText = "🔍 Mengecek database coverage untuk: " + input + "...\n\n✅ Area tersebut sudah ter-cover jaringan Fiber Optic Mekarin Akses! Mau daftar sekarang?";
            addBotMsg(botResponseText);
            loadOptions("registrasi");
            sendChatHistoryToBackend(input, botResponseText);
            return;
        }

        // Check if input matches any of the keyword-based quick options
        let foundQuickOption = false;
        for (const item of keywordsKB) { 
            if (item.keys.some(k => input.toLowerCase().includes(k))) { 
                botResponseText = kb[item.target].msg;
                addBotMsg(botResponseText); 
                loadOptions(item.target); 
                foundQuickOption = true;
                sendChatHistoryToBackend(input, botResponseText);
                break; 
            } 
        } 

        if (foundQuickOption) {
            return;
        }

        // If not a quick option, call the chatbot API
        try {
            const response = await fetch('/api/api_chatbot.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message: input, action: 'get_bot_response' })
            });
            const data = await response.json();

            if (data.success) {
                botResponseText = data.message;
                addBotMsg(botResponseText);
                if (data.options && data.options.length > 0) {
                    renderQuickReplies(data.options);
                } else {
                    loadOptions("start");
                }
            } else {
                botResponseText = data.message; // Fallback message from API
                addBotMsg(botResponseText); 
                if (data.options && data.options.length > 0) {
                    renderQuickReplies(data.options);
                } else {
                    loadOptions("start");
                }
            }
            sendChatHistoryToBackend(input, botResponseText);
        } catch (error) {
            console.error('Error fetching from chatbot API:', error);
            botResponseText = "Maaf, terjadi kesalahan saat menghubungi asisten. Mohon coba lagi nanti.";
            addBotMsg(botResponseText);
            loadOptions("start");
            sendChatHistoryToBackend(input, botResponseText);
        }
    }, 600); 
}

sendChat.onclick = handleUserInput; 
chatInput.onkeypress = (e) => { if (e.key === "Enter") handleUserInput(); };

function renderQuickReplies(options) {
    if (!options || !Array.isArray(options) || options.length === 0) return;
    const container = document.createElement("div");
    container.className = "flex flex-wrap gap-2 mt-2 mb-4";
    options.forEach(opt => {
        const b = document.createElement("button");
        b.className = "px-4 py-2 bg-white/10 border border-white/20 rounded-xl text-[12px] font-bold hover:bg-gold-500 hover:text-purple-950 transition capitalize whitespace-nowrap";
        b.innerText = opt;
        b.onclick = () => {
            addUserMsg(opt);
            setTimeout(() => {
                fetchQuickReplyResponse(opt);
            }, 500);
        };
        container.appendChild(b);
    });
    msgD.appendChild(container);
    msgD.scrollTop = msgD.scrollHeight;
}

async function fetchQuickReplyResponse(userText) {
    try {
        const response = await fetch('/api/api_chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: userText, action: 'get_bot_response' })
        });
        const data = await response.json();
        if (data.success) {
            addBotMsg(data.message.replace(/\n/g, "<br>"));
            if (data.options && data.options.length > 0) {
                renderQuickReplies(data.options);
            }
        } else {
            addBotMsg(data.message.replace(/\n/g, "<br>"));
            if (data.options && data.options.length > 0) {
                renderQuickReplies(data.options);
            }
        }
        sendChatHistoryToBackend(userText, data.message || data.message);
    } catch (error) {
        console.error('Error fetching quick reply response:', error);
        addBotMsg("Maaf, terjadi kesalahan saat menghubungi asisten. Mohon coba lagi nanti.");
    }
}


document.getElementById("close-chat").onclick = () => chatW.classList.add("hidden");
