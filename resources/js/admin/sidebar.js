// === Jam Dinamis GMT+8 Makassar (WITA) ===
function updateClock() {
  const now = new Date();

  const timeFormatter = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Makassar', // GMT+8 
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false,
  });

  const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Makassar',
    weekday: 'short',
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });

  const formattedTime = timeFormatter.format(now).replace(/\./g, ':');
  const formattedDate = dateFormatter.format(now);

  const clockEl = document.getElementById('liveClock');
  const dateEl = document.getElementById('liveDate');

  if (clockEl) {
    clockEl.textContent = `${formattedTime} WITA`;
  }
  if (dateEl) {
    dateEl.textContent = `${formattedDate} • GMT+8 Makassar`;
  }
}

updateClock();
setInterval(updateClock, 1000);

// === Toggle Sidebar untuk Layar Mobile ===
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function toggleSidebar() {
  sidebar.classList.toggle('-translate-x-full');
  sidebarOverlay.classList.toggle('hidden');
}

if (sidebar && window.innerWidth < 1024) {
  sidebar.classList.add('-translate-x-full');
}

if (menuToggle && sidebar && sidebarOverlay) {
  menuToggle.addEventListener('click', toggleSidebar);
  sidebarOverlay.addEventListener('click', toggleSidebar);
}

// === Modal Konfirmasi Keluar Sesi ===
const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const cancelLogout = document.getElementById('cancelLogout');

function openLogoutModal() {
  logoutModal.classList.remove('hidden');
  logoutModal.classList.add('flex');
}

function closeLogoutModal() {
  logoutModal.classList.add('hidden');
  logoutModal.classList.remove('flex');
}

if (logoutBtn && logoutModal && cancelLogout) {
  logoutBtn.addEventListener('click', openLogoutModal);
  cancelLogout.addEventListener('click', closeLogoutModal);

  logoutModal.addEventListener('click', (e) => {
    if (e.target === logoutModal) {
      closeLogoutModal();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
      closeLogoutModal();
    }
  });
}

