// MedDesk Pro — Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Sidebar toggle
    const hbg = document.getElementById('hbg');
    const sb = document.getElementById('sb');
    const ov = document.getElementById('ov');
    
    if (hbg && sb && ov) {
        hbg.addEventListener('click', function() {
            sb.classList.toggle('open');
            ov.classList.toggle('on');
        });
        
        ov.addEventListener('click', function() {
            sb.classList.remove('open');
            ov.classList.remove('on');
        });
    }
    
    // Auto-hide flash messages
    const flashes = document.querySelectorAll('.flash');
    flashes.forEach(flash => {
        setTimeout(() => {
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 300);
        }, 4000);
    });
    
    // Status update via AJAX (for admin)
    const statusSelects = document.querySelectorAll('.status-update');
    statusSelects.forEach(select => {
        select.addEventListener('change', async function() {
            const ticketId = this.dataset.id;
            const status = this.value;
            
            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('status', status);
            formData.append('_csrf', document.querySelector('[name="_csrf"]')?.value || '');
            
            try {
                const response = await fetch('ajax/update_status.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    showToast('تم تحديث الحالة بنجاح', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(result.error || 'حدث خطأ', 'error');
                }
            } catch (e) {
                showToast('خطأ في الاتصال', 'error');
            }
        });
    });
    
    // Toast notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('tm');
        const toastIcon = document.getElementById('ti');
        
        if (toast && toastMsg && toastIcon) {
            toastMsg.textContent = message;
            toast.className = 'toast show ' + (type === 'success' ? 'tok' : 'terr');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    }
    
    // Character counter for textarea
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(ta => {
        const max = ta.getAttribute('maxlength');
        const counter = document.createElement('div');
        counter.className = 'fchar';
        counter.textContent = `0 / ${max}`;
        ta.parentNode.appendChild(counter);
        
        ta.addEventListener('input', function() {
            counter.textContent = `${this.value.length} / ${max}`;
        });
    });
});