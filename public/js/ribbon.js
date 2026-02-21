(function ($) {
    'use strict';

    $(document).ready(function () {
        if (typeof gor_settings === 'undefined') return;

        var $overlay = $('#gor-ribbon-overlay');
        if (!$overlay.length) return;

        const type = gor_settings.animation_type || 'ribbon';

        if (type === 'ribbon') {
            initRibbonMode($overlay);
        } else {
            initFireworksMode($overlay);
        }

        function initRibbonMode($el) {
            // Custom Scissors Cursor
            $(document).on('mousemove.gor', function (e) {
                $('.gor-scissors').css({
                    left: e.clientX + 'px',
                    top: e.clientY + 'px'
                });
            });

            $el.find('.gor-bow, .gor-ribbon-container').on('click', function () {
                finishCeremony($el);
            });
        }

        function initFireworksMode($el) {
            const canvas = document.getElementById('gor-fireworks-canvas');
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;

            $('#gor-launch-btn').one('click', function() {
                $(this).fadeOut();
                startFireworks(canvas, ctx);
                setTimeout(() => finishCeremony($el), 4000);
            });
        }

        function finishCeremony($el) {
            if ($el.hasClass('gor-cut')) return;
            $el.addClass('gor-cut');
            $(document).off('mousemove.gor');

            if (gor_settings.confetti === 'yes' && gor_settings.animation_type === 'ribbon') {
                launchConfetti();
            }

            // Set cookie for 30 days
            setCookie('gor_ribbon_cut', 'true', 30);

            setTimeout(() => $el.remove(), 2500);
        }

        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }

        function launchConfetti() {
            const colors = ['#f1c40f', '#e74c3c', '#3498db', '#2ecc71', '#9b59b6', '#ffffff'];
            for (let i = 0; i < 150; i++) {
                createParticle(colors);
            }
        }

        function createParticle(colors) {
            const particle = document.createElement('div');
            particle.className = 'gor-confetti-particle';
            const size = Math.random() * 10 + 5;
            Object.assign(particle.style, {
                position: 'fixed', width: size+'px', height: (size*0.5)+'px',
                backgroundColor: colors[Math.floor(Math.random()*colors.length)],
                left: Math.random()*100+'vw', top: '-20px', zIndex: '99999999'
            });
            document.body.appendChild(particle);
            particle.animate([
                { transform: 'translateY(0) rotate(0)', opacity: 1 },
                { transform: 'translateY(110vh) translateX('+(Math.random()-0.5)*200+'px) rotate(720deg)', opacity: 0 }
            ], { duration: (Math.random()*3+2)*1000, easing: 'ease-out' }).onfinish = () => particle.remove();
        }

        /**
         * Enhanced Fireworks Engine
         */
        function startFireworks(canvas, ctx) {
            let particles = [];
            function loop() {
                if ($overlay.length === 0) return;
                ctx.fillStyle = 'rgba(0,0,0,0.1)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                if (Math.random() < 0.1) {
                    createFirework(canvas.width/2 + (Math.random()-0.5)*400, canvas.height);
                }
                
                particles.forEach((p, i) => {
                    p.update();
                    p.draw(ctx);
                    if (p.alpha <= 0) particles.splice(i, 1);
                });
                requestAnimationFrame(loop);
            }

            function createFirework(x, y) {
                const color = `hsl(${Math.random()*360}, 100%, 50%)`;
                const count = 100;
                const targetY = Math.random() * (canvas.height / 2);
                for (let i = 0; i < count; i++) {
                    particles.push(new Particle(x, targetY, color));
                }
            }

            class Particle {
                constructor(x, y, color) {
                    this.x = x; this.y = y; this.color = color;
                    this.alpha = 1;
                    this.velocity = {
                        x: (Math.random() - 0.5) * 8,
                        y: (Math.random() - 0.5) * 8
                    };
                }
                update() {
                    this.x += this.velocity.x;
                    this.y += this.velocity.y;
                    this.velocity.y += 0.05; // gravity
                    this.alpha -= 0.01;
                }
                draw(c) {
                    c.save();
                    c.globalAlpha = this.alpha;
                    c.fillStyle = this.color;
                    c.beginPath();
                    c.arc(this.x, this.y, 2, 0, Math.PI*2);
                    c.fill();
                    c.restore();
                }
            }
            loop();
        }
    });

})(jQuery);

