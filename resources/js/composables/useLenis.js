import { onMounted, onUnmounted } from 'vue';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function useLenis() {
    let lenis = null;
    let rafCallback = null;

    onMounted(() => {
        lenis = new Lenis({
            duration: 1.1,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
        });

        lenis.on('scroll', ScrollTrigger.update);

        rafCallback = (time) => {
            lenis?.raf(time * 1000);
        };

        gsap.ticker.add(rafCallback);
        gsap.ticker.lagSmoothing(0);
    });

    onUnmounted(() => {
        if (rafCallback) {
            gsap.ticker.remove(rafCallback);
            rafCallback = null;
        }
        if (lenis) {
            lenis.destroy();
            lenis = null;
        }
    });
}
