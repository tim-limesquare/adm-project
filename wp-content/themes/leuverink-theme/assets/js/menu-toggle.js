(function(){
    document.addEventListener('DOMContentLoaded', function(){
        var btn = document.querySelector('.menu-toggle');
        var body = document.body;
        var nav = document.querySelector('.nav-list');
        var backdrop = document.querySelector('.nav-backdrop');
        if (!btn || !nav) return;

        function openNav(){
            // position nav right under header using viewport coords
            var header = document.querySelector('header');
            var headerBottom = header ? Math.max(0, Math.round(header.getBoundingClientRect().bottom)) : 0;
            // top measured in px from viewport top
            nav.style.top = headerBottom + 'px';
            nav.style.height = 'calc(100vh - ' + headerBottom + 'px)';
            btn.setAttribute('aria-expanded','true');
            btn.classList.add('open');
            body.classList.add('nav-open');
        }

        function closeNav(){
            btn.setAttribute('aria-expanded','false');
            btn.classList.remove('open');
            body.classList.remove('nav-open');
            // reset top after closing
            nav.style.top = '';
            nav.style.height = '';
        }

        btn.addEventListener('click', function(e){
            e.stopPropagation();
            if (body.classList.contains('nav-open')) closeNav(); else openNav();
        });

        if (backdrop) backdrop.addEventListener('click', function(){ closeNav(); });

        // reposition on resize/scroll while open
        window.addEventListener('resize', function(){ if (body.classList.contains('nav-open')) openNav(); });
        window.addEventListener('scroll', function(){ if (body.classList.contains('nav-open')) openNav(); });

        // close when pressing Escape
        document.addEventListener('keydown', function(e){
            if (e.key === 'Escape' && body.classList.contains('nav-open')) {
                closeNav();
                btn.focus();
            }
        });

        // close when clicking a link inside nav
        nav.querySelectorAll('a').forEach(function(a){
            a.addEventListener('click', function(){ closeNav(); });
        });
    });
})();
