<script lang="ts">
  import type { SiteConfig } from '../types';

  interface Props {
    site: SiteConfig;
  }

  let { site }: Props = $props();
</script>

<section id="contact" class="section">
  <div class="container">
    <div class="contact-card">
      <div class="contact-main">
        <p class="section-eyebrow">Contact &amp; Community</p>
        <h2 class="section-title">お問い合わせ・最新情報</h2>
        <p class="contact-text">
          イベントに関するご質問や企画のご相談は、お問い合わせフォームよりお気軽にご連絡ください。最新情報や当日の様子はハッシュタグでも発信しています。
        </p>

        <div class="hashtag-row" aria-label="ハッシュタグ">
          <span class="hashtag primary">{site.hashtag}</span>
          {#each site.relatedHashtags as tag (tag)}
            <span class="hashtag">{tag}</span>
          {/each}
        </div>
      </div>

      <div class="contact-actions">
        <a href={site.contactFormUrl} target="_blank" rel="noopener noreferrer" class="contact-btn">
          Googleフォームで問い合わせる
          <span aria-hidden="true">↗</span>
        </a>

        {#each site.socialLinks as link (link.url)}
          <a href={link.url} target="_blank" rel="noopener noreferrer" class="social-btn">
            {link.label}
            <span aria-hidden="true">↗</span>
          </a>
        {/each}
      </div>
    </div>

    <p class="disclaimer">{site.disclaimer}</p>
  </div>
</section>

<style>
  .contact-card {
    display: grid;
    grid-template-columns: 1.35fr 0.85fr;
    gap: 2rem;
    align-items: center;
    padding: 2.5rem;
    border-radius: var(--radius-lg);
    background: linear-gradient(
      135deg,
      var(--color-primary-dark) 0%,
      var(--color-primary) 65%,
      #6366f1 100%
    );
    color: #ffffff;
    box-shadow: var(--shadow-lg);
  }

  .contact-card .section-eyebrow {
    color: #fed7aa;
  }

  .contact-card .section-title {
    color: #ffffff;
  }

  .contact-text {
    margin: 0 0 1.25rem;
    color: rgba(255, 255, 255, 0.88);
    font-size: 0.96rem;
  }

  .hashtag-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .hashtag {
    padding: 0.28rem 0.75rem;
    border-radius: var(--radius-pill);
    background: rgba(255, 255, 255, 0.14);
    color: #ffffff;
    font-family: var(--font-display);
    font-size: 0.85rem;
    font-weight: 700;
  }

  .hashtag.primary {
    background: var(--color-accent);
  }

  .contact-actions {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
  }

  .contact-btn,
  .social-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.9rem 1.35rem;
    border-radius: var(--radius-pill);
    text-decoration: none;
    font-weight: 700;
    font-size: 0.94rem;
    transition:
      transform 0.15s ease,
      background-color 0.15s ease;
  }

  .contact-btn {
    background: #ffffff;
    color: var(--color-primary-dark);
  }

  .contact-btn:hover {
    background: var(--color-accent-light);
    transform: translateY(-2px);
  }

  .social-btn {
    background: rgba(255, 255, 255, 0.14);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

  .social-btn:hover {
    background: rgba(255, 255, 255, 0.24);
    transform: translateY(-1px);
  }

  .disclaimer {
    margin: 1.5rem 0 0;
    font-size: 0.84rem;
    color: var(--color-text-subtle);
    text-align: center;
  }

  @media (max-width: 760px) {
    .contact-card {
      grid-template-columns: 1fr;
      padding: 1.75rem;
    }
  }
</style>
