const slides = document.querySelectorAll('.slide');
const nextBtn = document.querySelector('.next');
const prevBtn = document.querySelector('.prev');
let currentSlide = 0;

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.remove('active');
    if (i === index) slide.classList.add('active');
  });
}

nextBtn.addEventListener('click', () => {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
});

prevBtn.addEventListener('click', () => {
  currentSlide = (currentSlide - 1 + slides.length) % slides.length;
  showSlide(currentSlide);
});

// auto-slide tiap 5 detik
setInterval(() => {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
}, 5000);

// --- Top Up page handlers (only run if topup form exists) ---
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('topup-form');
  if (!form) return; // not on topup page

  const presets = document.querySelectorAll('.preset-btn');
  const customAmount = document.getElementById('custom-amount');
  const payment = document.getElementById('payment');
  const playerIdInput = document.getElementById('player-id');
  const modalOverlay = document.getElementById('modal-overlay');
  const summary = document.getElementById('summary');
  const modalConfirm = document.getElementById('modal-confirm');
  const modalCancel = document.getElementById('modal-cancel');

  let selectedAmount = 0;

  presets.forEach(btn => {
    btn.addEventListener('click', () => {
      // mark active
      presets.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      selectedAmount = Number(btn.dataset.amount) || 0;
      // clear custom field
      if (customAmount) customAmount.value = '';
    });
  });

  if (customAmount) {
    customAmount.addEventListener('input', () => {
      // deselect presets
      presets.forEach(b => b.classList.remove('active'));
      selectedAmount = Number(customAmount.value) || 0;
    });
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const playerId = playerIdInput.value.trim();
    const payMethod = payment.value;
    const amount = selectedAmount;

    if (!playerId) {
      alert('Masukkan Player ID atau username.');
      playerIdInput.focus();
      return;
    }
    if (!amount || amount < 1000) {
      alert('Pilih nominal top-up yang valid (minimal Rp 1.000).');
      return;
    }
    if (!payMethod) {
      alert('Pilih metode pembayaran.');
      payment.focus();
      return;
    }

    // show confirmation modal
    summary.innerHTML = `
      <p><strong>Player ID:</strong> ${escapeHtml(playerId)}</p>
      <p><strong>Nominal:</strong> Rp ${numberWithCommas(amount)}</p>
      <p><strong>Metode:</strong> ${escapeHtml(payment.options[payment.selectedIndex].text)}</p>
    `;
    modalOverlay.classList.remove('hidden');
  });

  modalCancel.addEventListener('click', () => {
    modalOverlay.classList.add('hidden');
  });

  modalOverlay.addEventListener('click', (ev) => {
    if (ev.target === modalOverlay) modalOverlay.classList.add('hidden');
  });

  modalConfirm.addEventListener('click', () => {
    // simulate payment success
    modalOverlay.classList.add('hidden');
    alert('Pembayaran berhasil. Diamond akan dikirim dalam beberapa menit.');
    form.reset();
    presets.forEach(b => b.classList.remove('active'));
    selectedAmount = 0;
  });

  // helpers
  function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  function escapeHtml(text) {
    return text.replace(/[&<>"'`]/g, (c) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'
    }[c]));
  }
});
