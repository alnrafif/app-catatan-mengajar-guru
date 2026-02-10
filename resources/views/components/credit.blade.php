
<style>
/* Custom Premium Animations */
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes spin-slow-reverse {
    from { transform: rotate(360deg); }
    to { transform: rotate(0deg); }
}

@keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes glow {
    0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
    50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8), 0 0 60px rgba(147, 51, 234, 0.6); }
}

.animate-spin-slow {
    animation: spin-slow 8s linear infinite;
}

.animate-spin-slow-reverse {
    animation: spin-slow-reverse 6s linear infinite;
}

.animate-gradient-shift {
    background-size: 200% 200%;
    animation: gradient-shift 3s ease infinite;
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-glow {
    animation: glow 2s ease-in-out infinite;
}

/* Premium Hover Effects */
.premium-glow:hover {
    box-shadow: 0 0 30px rgba(59, 130, 246, 0.6), 0 0 60px rgba(147, 51, 234, 0.4);
}

/* Glassmorphism Effect */
.glass-effect {
    background: rgba(17, 24, 39, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<div id="creditModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50 backdrop-blur-xl">

    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-blue-500 rounded-full opacity-10 blur-3xl animate-pulse" style="top: 10%; left: 10%;"></div>
        <div class="absolute w-96 h-96 bg-purple-500 rounded-full opacity-10 blur-3xl animate-pulse" style="top: 60%; right: 10%; animation-delay: 1s;"></div>
        <div class="absolute w-96 h-96 bg-pink-500 rounded-full opacity-10 blur-3xl animate-pulse" style="bottom: 10%; left: 50%; animation-delay: 2s;"></div>
    </div>

    <div class="relative glass-effect rounded-2xl shadow-2xl p-8 max-w-lg w-full mx-4 transform transition-all duration-500 scale-95 opacity-0 animate-glow">

        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-2xl opacity-20 blur-xl"></div>

        <div class="relative z-10">

            <div class="text-center mb-8">

                <div class="relative inline-block mb-6 animate-float">

                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full animate-spin-slow opacity-75 blur-sm"></div>

                    <div class="absolute inset-1 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full animate-spin-slow-reverse opacity-50 blur-sm"></div>

                    <div class="relative w-24 h-24 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 rounded-full flex items-center justify-center shadow-2xl premium-glow">
                        <i class="fas fa-code text-white text-4xl animate-pulse"></i>
                    </div>

                    <div class="absolute -top-2 -right-2 w-6 h-6 bg-yellow-400 rounded-full animate-ping"></div>
                    <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-blue-400 rounded-full animate-ping" style="animation-delay: 0.5s;"></div>
                    <div class="absolute top-0 -left-3 w-3 h-3 bg-purple-400 rounded-full animate-ping" style="animation-delay: 1s;"></div>
                </div>

                <h3 class="text-3xl font-bold bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent mb-2 animate-gradient-shift">
                    Alnrafif
                </h3>

                <p class="text-gray-300 text-lg mb-4 tracking-wider animate-float">FULL STACK DEVELOPER</p>

                <div class="flex items-center justify-center space-x-6 text-sm">
                    <div class="flex items-center space-x-2 px-3 py-1 bg-blue-900 bg-opacity-50 rounded-full border border-blue-500 border-opacity-30 glass-effect">
                        <i class="fas fa-calendar-alt text-blue-400"></i>
                        <span class="text-blue-300 font-medium">2026</span>
                    </div>
                    <div class="flex items-center space-x-2 px-3 py-1 bg-purple-900 bg-opacity-50 rounded-full border border-purple-500 border-opacity-30 glass-effect">
                        <i class="fas fa-map-marker-alt text-purple-400"></i>
                        <span class="text-purple-300 font-medium">Indonesia</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-6 mb-6">
                <h4 class="text-center text-gray-300 text-sm font-semibold mb-4 tracking-wider animate-gradient-shift">TECH STACK</h4>
                <div class="flex flex-wrap justify-center gap-2">
                    <div class="group relative">
                        <span class="px-3 py-1 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-full text-xs font-medium shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:shadow-red-500/50">
                            Laravel
                        </span>
                        <div class="absolute inset-0 bg-red-500 rounded-full blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </div>
                    <div class="group relative">
                        <span class="px-3 py-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-full text-xs font-medium shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:shadow-blue-500/50">
                            PHP
                        </span>
                        <div class="absolute inset-0 bg-blue-500 rounded-full blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </div>
                    <div class="group relative">
                        <span class="px-3 py-1 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-full text-xs font-medium shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:shadow-green-500/50">
                            MySQL
                        </span>
                        <div class="absolute inset-0 bg-green-500 rounded-full blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </div>
                    <div class="group relative">
                        <span class="px-3 py-1 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-full text-xs font-medium shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:shadow-purple-500/50">
                            Tailwind
                        </span>
                        <div class="absolute inset-0 bg-purple-500 rounded-full blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </div>
                    <div class="group relative">
                        <span class="px-3 py-1 bg-gradient-to-r from-yellow-600 to-yellow-700 text-white rounded-full text-xs font-medium shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:shadow-yellow-500/50">
                            JavaScript
                        </span>
                        <div class="absolute inset-0 bg-yellow-500 rounded-full blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center space-x-3">
                <button onclick="closeCreditModal()" class="group relative px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                    <span class="relative z-10 flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Close
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-600 to-gray-700 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
                <button onclick="copyCreditInfo()" class="group relative px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg hover:shadow-blue-500/50">
                    <span class="relative z-10 flex items-center">
                        <i class="fas fa-copy mr-2"></i>
                        Copy Info
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-purple-700 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="creditButton" class="fixed bottom-6 right-6 z-40">
    <button onclick="showCreditModal()" class="group relative bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-full shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center space-x-2">
        <i class="fas fa-info-circle"></i>
        <span class="hidden group-hover:inline-block">Credit</span>
    </button>
</div>

<footer class="fixed bottom-0 left-0 right-0 bg-transparent text-white py-3 px-4 z-30">
    <div class="container mx-auto text-center">
        <div class="inline-block bg-opacity-50 rounded-lg px-4 py-2">
            <p class="text-sm font-medium animate-pulse">
                Developed with ❤️ by <span class="font-semibold text-blue-400">Alnrafif</span> © 2026
            </p>
        </div>
    </div>
</footer>

<script>
// Credit Modal Functions
function showCreditModal() {
    const modal = document.getElementById('creditModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Animate modal appearance
    setTimeout(() => {
        modal.querySelector('.transform').classList.remove('scale-95', 'opacity-0');
        modal.querySelector('.transform').classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeCreditModal() {
    const modal = document.getElementById('creditModal');
    const modalContent = modal.querySelector('.transform');

    modalContent.classList.add('scale-95', 'opacity-0');
    modalContent.classList.remove('scale-100', 'opacity-100');

    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

function copyCreditInfo() {
    const creditText = `Developer: Alnrafif\nYear: 2026\nTech: Laravel, PHP, MySQL, Tailwind CSS, JavaScript`;

    navigator.clipboard.writeText(creditText).then(() => {
        // Show success notification
        showNotification('Credit info copied to clipboard!', 'success');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = creditText;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showNotification('Credit info copied to clipboard!', 'success');
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300`;

    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    notification.classList.add(bgColor, 'text-white');
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
        notification.classList.add('translate-x-0');
    }, 10);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        notification.classList.remove('translate-x-0');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreditModal();
    }
});

// Close modal on background click
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('creditModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeCreditModal();
            }
        });
    }
});
</script>
