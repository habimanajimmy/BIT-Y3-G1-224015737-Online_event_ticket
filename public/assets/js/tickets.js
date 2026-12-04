const copyButtons = document.querySelectorAll('[data-copy-ticket]');

function showCopyNotice(message, success = true) {
    let notice = document.querySelector('.copy-notice');
    if (!notice) {
        notice = document.createElement('div');
        notice.className = 'copy-notice';
        notice.setAttribute('role', 'status');
        notice.setAttribute('aria-live', 'polite');
        document.body.appendChild(notice);
    }

    notice.textContent = message;
    notice.className = `copy-notice ${success ? 'copy-success' : 'copy-error'} show`;
    notice.style.cssText = 'position:fixed!important;left:50%!important;bottom:24px!important;transform:translateX(-50%)!important;z-index:99999!important;display:block!important;visibility:visible!important;opacity:1!important;pointer-events:none!important;background:' + (success ? '#16a34a' : '#dc2626') + '!important;color:#fff!important;padding:14px 18px!important;border-radius:12px!important;font-weight:800!important;text-align:center!important;box-shadow:0 12px 30px rgba(31,22,51,.22)!important;max-width:calc(100vw - 32px)!important';
    clearTimeout(notice.hideTimer);
    notice.hideTimer = setTimeout(() => {
        notice.classList.remove('show');
        notice.style.opacity = '0';
        notice.style.visibility = 'hidden';
    }, 3000);
}

function legacyCopy(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.left = '-9999px';
    textarea.style.top = '0';
    document.body.appendChild(textarea);
    textarea.focus();
    textarea.select();
    textarea.setSelectionRange(0, textarea.value.length);

    let copied = false;
    try {
        copied = document.execCommand('copy');
    } catch (error) {
        copied = false;
    }

    textarea.remove();
    return copied;
}

async function copyTicketCode(button) {
    const code = (button.dataset.copyTicket || '').trim();
    if (!code) {
        showCopyNotice('No ticket code available.', false);
        return;
    }

    let copied = false;

    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(code);
            copied = true;
        } catch (error) {
            copied = false;
        }
    }

    if (!copied) copied = legacyCopy(code);

    if (copied) {
        button.textContent = 'Copied!';
        button.classList.add('copied');

        let confirmation = button.parentElement.querySelector('.ticket-copy-confirmation');
        if (!confirmation) {
            confirmation = document.createElement('div');
            confirmation.className = 'ticket-copy-confirmation';
            button.parentElement.appendChild(confirmation);
        }
        confirmation.textContent = `${code} — Copied`;
        confirmation.classList.add('show');
        showCopyNotice(`${code} — Copied`);

        setTimeout(() => {
            button.textContent = 'Copy Code';
            button.classList.remove('copied');
            confirmation.classList.remove('show');
        }, 3000);
    } else {
        showCopyNotice('Could not copy automatically. Select the code and copy it.', false);
    }
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-copy-ticket]');
    if (button) copyTicketCode(button);
});
