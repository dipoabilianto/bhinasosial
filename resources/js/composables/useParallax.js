import { onMounted, onUnmounted } from 'vue';

export function useParallax(containerRef) {
  let rafId = null;
  const state = { x: 0.5, y: 0.5, scroll: 0 };

  function update() {
    if (!containerRef.value) return;
    containerRef.value.style.setProperty('--mx', state.x);
    containerRef.value.style.setProperty('--my', state.y);
    containerRef.value.style.setProperty('--scroll', state.scroll);
    rafId = null;
  }

  function schedule() {
    if (!rafId) rafId = requestAnimationFrame(update);
  }

  function onMouseMove(e) {
    if (!containerRef.value) return;
    const rect = containerRef.value.getBoundingClientRect();
    state.x = ((e.clientX - rect.left) / rect.width).toFixed(4);
    state.y = ((e.clientY - rect.top) / rect.height).toFixed(4);
    schedule();
  }

  function onScroll() {
    if (!containerRef.value) return;
    const rect = containerRef.value.getBoundingClientRect();
    const wh = window.innerHeight;
    const offset = wh - rect.top;
    const progress = Math.max(0, Math.min(1, offset / (wh + rect.height)));
    state.scroll = progress.toFixed(4);
    schedule();
  }

  function onResize() { onScroll(); }

  onMounted(() => {
    window.addEventListener('mousemove', onMouseMove, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize, { passive: true });
    onScroll();
  });

  onUnmounted(() => {
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('resize', onResize);
    if (rafId) cancelAnimationFrame(rafId);
  });
}
