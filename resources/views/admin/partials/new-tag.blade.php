<style>
    .new-tag {
        display: inline-flex;
        align-items: center;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        color: #fff;
        background: var(--cherry-grove);
        padding: 3px 8px;
        border-radius: 999px;
        animation: new-tag-pulse 1s ease-in-out infinite;
        white-space: nowrap;
    }
    @keyframes new-tag-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }
</style>
<script>
    (function () {
        document.querySelectorAll('.new-tag[data-created]').forEach(function (el) {
            var expireAt = new Date(el.dataset.created).getTime() + 15 * 60 * 1000;
            var sisa = expireAt - Date.now();
            if (sisa <= 0) {
                el.remove();
            } else {
                setTimeout(function () { el.remove(); }, sisa);
            }
        });
    })();
</script>