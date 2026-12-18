/* Comportamentos simples do portal e do painel (sem dependências). */
document.addEventListener('DOMContentLoaded', function () {

    // Menu mobile do site
    var menuBtn = document.getElementById('menu-toggle');
    var menu = document.getElementById('mobile-menu');
    if (menuBtn && menu) {
        menuBtn.addEventListener('click', function () {
            var hidden = menu.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', String(!hidden));
        });
    }

    // Menu lateral do painel (celular)
    var sideBtn = document.getElementById('sidebar-toggle');
    var sidebar = document.getElementById('sidebar');
    if (sideBtn && sidebar) {
        sideBtn.addEventListener('click', function () {
            var closed = sidebar.classList.toggle('-translate-x-full');
            sideBtn.setAttribute('aria-expanded', String(!closed));
        });
    }

    // Confirmação antes de excluir: <form data-confirm="Tem certeza?">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // Pré-visualização de imagem escolhida: <input type="file" data-preview="id-da-img">
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.getElementById(input.getAttribute('data-preview'));
            if (target && input.files && input.files[0]) {
                target.src = URL.createObjectURL(input.files[0]);
                target.classList.remove('hidden');
            }
        });
    });

    // Alterna os campos "toda semana" / "data específica" no cadastro de horários
    var recurrence = document.querySelectorAll('input[name=recurrence]');
    if (recurrence.length) {
        var apply = function () {
            var checked = document.querySelector('input[name=recurrence]:checked');
            var weekly = !checked || checked.value === 'weekly';
            var w = document.getElementById('field-weekday');
            var d = document.getElementById('field-date');
            if (w) { w.classList.toggle('hidden', !weekly); }
            if (d) { d.classList.toggle('hidden', weekly); }
        };
        recurrence.forEach(function (r) { r.addEventListener('change', apply); });
        apply();
    }

    // Visualizador de fotos da galeria: <a href="foto-grande" data-lightbox data-alt="legenda">
    var links = document.querySelectorAll('a[data-lightbox]');
    if (links.length) {
        var dlg = document.createElement('dialog');
        if (typeof dlg.showModal === 'function') {
            dlg.className = 'lightbox';
            dlg.setAttribute('aria-label', 'Visualizador de foto');
            dlg.innerHTML = '<button type="button" class="lightbox-close" aria-label="Fechar">&times;</button><img alt=""><p class="lightbox-caption"></p>';
            document.body.appendChild(dlg);
            var img = dlg.querySelector('img');
            var caption = dlg.querySelector('p');
            links.forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    img.src = a.href;
                    img.alt = a.getAttribute('data-alt') || '';
                    caption.textContent = a.getAttribute('data-alt') || '';
                    dlg.showModal();
                });
            });
            dlg.addEventListener('click', function (e) {
                if (e.target === dlg || e.target.classList.contains('lightbox-close')) { dlg.close(); }
            });
        }
    }
});
