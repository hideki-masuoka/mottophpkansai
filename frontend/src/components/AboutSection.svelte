<script lang="ts">
  interface Feature {
    index: string;
    title: string;
    body: string;
  }

  const features: Feature[] = [
    {
      index: '01',
      title: 'カンファレンス前後をもっと濃く',
      body: '前夜祭やアフターハックなど、本編の前後に語り合い・手を動かせる場を用意しています。',
    },
    {
      index: '02',
      title: 'どなたでも参加OK',
      body: 'PHPカンファレンス関西の参加者はもちろん、本編に参加できない方や初参加の方も大歓迎です。',
    },
    {
      index: '03',
      title: '関西の街ごと楽しむ企画',
      body: '京都・神戸・大阪など開催地の魅力を味わいながら、エンジニア同士の新しいつながりを広げます。',
    },
  ];
</script>

<section id="about" class="section">
  <div class="container">
    <div class="section-header">
      <p class="section-index">03</p>
      <h2 class="section-title">mottophpkansai とは</h2>
      <p class="section-lead">
        PHPカンファレンス関西の来場者体験をさらに良くするために集まった、有志による非公式コミュニティイベントです。
      </p>
    </div>

    <div class="feature-grid">
      {#each features as feature (feature.index)}
        <div class="feature-item">
          <span class="feature-index">{feature.index}</span>
          <h3 class="feature-title">{feature.title}</h3>
          <p class="feature-body">{feature.body}</p>
        </div>
      {/each}
    </div>
  </div>
</section>

<style>
  .feature-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 2rem;
    border-top: 1px solid var(--color-border);
    padding-top: 1.75rem;
  }

  .feature-item {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
  }

  .feature-index {
    font-family: var(--font-mono);
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--color-primary);
    letter-spacing: 0.04em;
  }

  .feature-title {
    margin: 0;
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--color-text);
    line-height: 1.4;
  }

  .feature-body {
    margin: 0;
    font-size: 0.9rem;
    color: var(--color-text-muted);
    line-height: 1.65;
  }

  @media (max-width: 820px) {
    .feature-grid {
      grid-template-columns: 1fr;
      gap: 1.5rem;
    }
  }
</style>
