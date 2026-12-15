<div id="modal-peringatan-perubahan" class="modal-backdrop modal-peringatan-backdrop"
    onclick="if(event.target===this) this.classList.remove('is-open')">
    <div class="modal-panel modal-peringatan-panel">
        <div class="peringatan-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </div>
        <h3>Belum Ada Perubahan</h3>
        <p id="teks-peringatan-perubahan">
            Kamu belum mengubah data apa pun. Ubah salah satu field terlebih dahulu sebelum menyimpan.
        </p>
        <div class="modal-actions" style="justify-content:center;">
            <button type="button" class="btn-primary btn"
                onclick="document.getElementById('modal-peringatan-perubahan').classList.remove('is-open')">
                Mengerti
            </button>
        </div>
    </div>
</div>

<style>
    /* Base modal — supaya partial ini standalone, gak gantung style page lain */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(11, 27, 18, .72);
        backdrop-filter: blur(3px);
        align-items: center;
        justify-content: center;
        z-index: 60;
        padding: 20px;
    }

    .modal-backdrop.is-open {
        display: flex;
    }

    .modal-panel {
        width: 100%;
        max-width: 440px;
        background: #0C2116;
        border: 1px solid rgba(248, 237, 217, .1);
        border-radius: var(--radius-lg);
        padding: 26px 26px 22px;
        animation: modal-in .16s ease;
    }

    @keyframes modal-in {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 8px;
    }

    @media (prefers-reduced-motion: reduce) {
        .modal-panel {
            animation: none !important;
        }
    }

    /* --- style khusus modal peringatan (yang udah ada sebelumnya) --- */
    .modal-peringatan-panel {
        max-width: 380px;
        text-align: center;
        padding: 30px 26px 24px;
    }

    .peringatan-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(240, 190, 73, .14);
        color: var(--wheat-sunrise);
    }

    .peringatan-icon svg {
        width: 26px;
        height: 26px;
    }

    .modal-peringatan-panel h3 {
        font-family: var(--font-display);
        font-weight: 400;
        font-size: 21px;
        letter-spacing: .01em;
        margin: 0 0 10px;
    }

    .modal-peringatan-panel p {
        font-size: 13.5px;
        line-height: 1.55;
        color: rgba(248, 237, 217, .6);
        margin: 0 0 22px;
    }
</style>

<script>
    // Tampilin modal peringatan, bisa dipanggil manual dari mana aja: tampilkanPeringatanPerubahan('pesan custom')
    window.tampilkanPeringatanPerubahan = function(pesan) {
        var modal = document.getElementById('modal-peringatan-perubahan');
        var teks = document.getElementById('teks-peringatan-perubahan');
        if (pesan) teks.textContent = pesan;
        modal.classList.add('is-open');
    };

    // Auto-cek semua form yang dikasih class "form-cek-perubahan"
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('form.form-cek-perubahan').forEach(function(form) {
            var nilaiAwal = {};

            var ambilNilai = function() {
                form.querySelectorAll('select, input:not([type=hidden]):not([type=submit]):not([type=button])')
                    .forEach(function(el) {
                        nilaiAwal[el.name] = el.value;
                    });
            };
            ambilNilai();

            form.addEventListener('submit', function(e) {
                var adaPerubahan = false;
                form.querySelectorAll('select, input:not([type=hidden]):not([type=submit]):not([type=button])')
                    .forEach(function(el) {
                        if (nilaiAwal[el.name] !== el.value) adaPerubahan = true;
                    });

                if (!adaPerubahan) {
                    e.preventDefault();
                    tampilkanPeringatanPerubahan(
                        form.dataset.pesanPeringatan ||
                        'Kamu belum mengubah data apa pun. Ubah salah satu field terlebih dahulu sebelum menyimpan.'
                    );
                }
            });
        });
    });
</script>