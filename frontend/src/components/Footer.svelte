<script lang="ts">
  interface Props {
    siteName: string;
  }

  let { siteName }: Props = $props();
</script>

<footer class="site-footer">
  <div class="container footer-inner">
    <p class="footer-brand">{siteName}</p>
    <p class="footer-copy">&copy; {new Date().getFullYear()} {siteName} Community</p>
  </div>
</footer>

<style>
  .site-footer {
    padding: 2rem 0 2.75rem;
    border-top: 1px solid var(--color-border);
    background: var(--color-surface);
  }

  .footer-inner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .footer-brand {
    margin: 0;
    font-family: var(--font-display);
    font-weight: 800;
    color: var(--color-text);
  }

  .footer-copy {
    margin: 0;
    font-size: 0.85rem;
    color: var(--color-text-subtle);
  }
</style>
