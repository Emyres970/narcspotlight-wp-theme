import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const PORT = 3000;
const HOST = '0.0.0.0';

const MIME_TYPES = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.json': 'application/json; charset=utf-8',
  '.zip': 'application/zip',
};

function renderPostCard(item) {
  return `
    <article class="sagely-post-card has-cream-background-color has-background">
      <figure class="wp-block-post-featured-image" style="margin:0 0 1rem;"><a href="#preview"><img src="${item.img}" alt="${item.title}" style="aspect-ratio:16/10;display:block;width:100%;object-fit:cover;" /></a></figure>
      <h3 class="wp-block-post-title has-army-green-color has-text-color has-large-font-size"><a href="#preview">${item.title}</a></h3>
      <time class="wp-block-post-date has-muted-color has-text-color has-small-font-size">${item.date}</time>
    </article>`;
}

function renderPreviewHtml() {
  const lovedPosts = [
    {
      title: 'The Best Style Icons Over 50 to Follow for Daily Outfit Inspiration',
      date: 'September 2, 2026',
      img: '/assets/images/cat-outfits.svg',
    },
    {
      title: 'How to Wear 80s Style Over 50 Without Looking Like a Halloween Costume',
      date: 'September 1, 2026',
      img: '/assets/images/cat-trends.svg',
    },
    {
      title: '18 Adorably Cute Outfits for Women Over 50 That Prove Age Is Just a Number',
      date: 'July 7, 2026',
      img: '/assets/images/cat-style-guides.svg',
    },
    {
      title: 'How to Wear Wide Leg Pants Over 50 Without Looking Overwhelming',
      date: 'July 6, 2026',
      img: '/assets/images/hero-closet.svg',
    },
  ];

  const latestPosts = [
    {
      title: 'Free Printable Chair Yoga Routine for Seniors: 8 Gentle Poses',
      date: 'December 10, 2026',
      img: '/assets/images/cat-style-guides.svg',
    },
    {
      title: '14 Spring Fashion Trends Women Over 50 Can Actually Wear',
      date: 'December 10, 2026',
      img: '/assets/images/cat-trends.svg',
    },
    {
      title: "14 Red Valentine's Day Outfits for Women Over 50",
      date: 'December 10, 2026',
      img: '/assets/images/cat-outfits.svg',
    },
    {
      title: 'How to Blend Gray Hair Over 50 Instead of Covering It',
      date: 'December 9, 2026',
      img: '/assets/images/author-portrait.svg',
    },
    {
      title: '12 Mother of the Groom Hairstyles Over 50 for Every Hair Length',
      date: 'December 9, 2026',
      img: '/assets/images/author-closet.svg',
    },
    {
      title: '14 Long Hair Ideas for Women Over 50 That Look Polished',
      date: 'December 9, 2026',
      img: '/assets/images/hero-closet.svg',
    },
  ];

  const outfitPosts = [
    {
      title: "14 Red Valentine's Day Outfits for Women Over 50",
      date: 'December 10, 2026',
      img: '/assets/images/cat-outfits.svg',
    },
    {
      title: '10 Effortless Linen Outfits for Women Over 50',
      date: 'September 16, 2026',
      img: '/assets/images/cat-style-guides.svg',
    },
    {
      title: 'Trending Outfits for Women Over 50 Right Now',
      date: 'September 3, 2026',
      img: '/assets/images/cat-trends.svg',
    },
  ];

  const styleGuidePosts = [
    {
      title: 'Capsule Wardrobe Essentials for Women Over 50',
      date: 'September 12, 2026',
      img: '/assets/images/cat-style-guides.svg',
    },
    {
      title: 'How to Dress for Your Proportions Without Following Rigid Rules',
      date: 'September 4, 2026',
      img: '/assets/images/hero-closet.svg',
    },
    {
      title: 'Neutral Color Palettes That Always Look Put Together',
      date: 'August 28, 2026',
      img: '/assets/images/cat-outfits.svg',
    },
  ];

  const trendPosts = [
    {
      title: '14 Spring Fashion Trends Women Over 50 Can Actually Wear',
      date: 'December 10, 2026',
      img: '/assets/images/cat-trends.svg',
    },
    {
      title: 'The Relaxed Blazer Silhouette Worth Trying This Season',
      date: 'November 14, 2026',
      img: '/assets/images/cat-outfits.svg',
    },
    {
      title: 'Elevated Everyday Accessories That Instantly Finish a Look',
      date: 'October 22, 2026',
      img: '/assets/images/cat-style-guides.svg',
    },
  ];

  return `<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sagely Chic — Live GitHub Theme Baseline Preview</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/style.css" />
  <style>
    :root {
      --wp--preset--color--army-green: #3B4D3A;
      --wp--preset--color--charcoal-black: #161616;
      --wp--preset--color--royal-blue: #1D4ED8;
      --wp--preset--color--burgundy: #732A37;
      --wp--preset--color--burgundy-dark: #591F29;
      --wp--preset--color--taupe-gold: #BEA680;
      --wp--preset--color--cream: #F3F0EA;
      --wp--preset--color--white: #FFFFFF;
      --wp--preset--color--ink: #111111;
      --wp--preset--color--muted: #555555;
      --wp--preset--color--border-dark: #222222;
      --wp--preset--font-family--montserrat: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --wp--preset--font-family--caveat: 'Caveat', cursive;
      --wp--preset--font-size--hero: clamp(2.1rem, 3.8vw, 2.95rem);
      --wp--preset--font-size--xx-large: clamp(1.65rem, 2.5vw, 2.25rem);
      --wp--preset--font-size--x-large: clamp(1.3rem, 2vw, 1.65rem);
      --wp--preset--font-size--large: clamp(1.1rem, 1.4vw, 1.3rem);
      --wp--preset--font-size--medium: 1rem;
      --wp--preset--font-size--small: 0.875rem;
    }
    body {
      font-family: var(--wp--preset--font-family--montserrat);
      color: var(--wp--preset--color--ink);
      background: var(--wp--preset--color--white);
      line-height: 1.65;
    }
    h1, h2, h3, h4 {
      font-family: var(--wp--preset--font-family--montserrat);
      font-weight: 700;
      line-height: 1.2;
      margin-top: 0;
    }
    .has-army-green-background-color { background-color: var(--wp--preset--color--army-green); }
    .has-charcoal-black-background-color { background-color: var(--wp--preset--color--charcoal-black); }
    .has-royal-blue-background-color { background-color: var(--wp--preset--color--royal-blue); }
    .has-burgundy-background-color { background-color: var(--wp--preset--color--burgundy); }
    .has-taupe-gold-background-color { background-color: var(--wp--preset--color--taupe-gold); }
    .has-cream-background-color { background-color: var(--wp--preset--color--cream); }
    .has-white-background-color { background-color: var(--wp--preset--color--white); }
    .has-white-color { color: var(--wp--preset--color--white); }
    .has-ink-color { color: var(--wp--preset--color--ink); }
    .has-army-green-color { color: var(--wp--preset--color--army-green); }
    .has-burgundy-color { color: var(--wp--preset--color--burgundy); }
    .has-muted-color { color: var(--wp--preset--color--muted); }
    .has-hero-font-size { font-size: var(--wp--preset--font-size--hero); }
    .has-x-large-font-size { font-size: var(--wp--preset--font-size--x-large); }
    .has-large-font-size { font-size: var(--wp--preset--font-size--large); }
    .has-medium-font-size { font-size: var(--wp--preset--font-size--medium); }
    .has-small-font-size { font-size: var(--wp--preset--font-size--small); }
    .has-text-align-center { text-align: center; }
    .wp-element-button {
      display: inline-block;
      text-decoration: none;
      padding: 0.75rem 2rem;
      font-family: var(--wp--preset--font-family--montserrat);
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
    }
    .preview-toolbar {
      background: #141E29;
      color: #fff;
      padding: 0.65rem 1.25rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      font-size: 0.82rem;
    }
    .preview-toolbar__actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .preview-toolbar__btn {
      display: inline-flex;
      align-items: center;
      background: #F3EFE7;
      color: #161616;
      text-decoration: none;
      font-weight: 700;
      padding: 0.4rem 0.8rem;
      border-radius: 3px;
      font-size: 0.78rem;
    }
    .preview-toolbar__btn--secondary {
      background: transparent;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.3);
    }
    .preview-flex { display: flex; align-items: center; justify-content: space-between; }
    .wp-block-navigation__container { display: flex; gap: 1.25rem; list-style: none; margin: 0; padding: 0; font-size: 0.875rem; font-weight: 600; align-items: center; }
    .wp-block-navigation__container li { position: relative; }
    .wp-block-navigation__container a { color: #111; text-decoration: none; display: inline-flex; align-items: center; gap: 0.3rem; }
    .wp-block-navigation__submenu-container { display: none; position: absolute; top: 100%; left: 0; min-width: 210px; background: #fff; border: 1px solid #ece8e1; list-style: none; margin: 0; padding: 0.5rem 0; box-shadow: 0 8px 20px rgba(0,0,0,0.08); z-index: 60; }
    .wp-block-navigation__container li.has-child:hover > .wp-block-navigation__submenu-container { display: block; }
    .wp-block-navigation__submenu-container a { display: block; padding: 0.5rem 1rem; font-weight: 500; font-size: 0.85rem; }
    .preview-hero-grid { display: grid; grid-template-columns: 1fr 1fr; align-items: center; }
    .preview-cat-grid { display: grid; grid-template-columns: repeat(3, 1fr); }
    .preview-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
    .preview-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
    .preview-author-grid { display: grid; grid-template-columns: 42% 58%; align-items: center; }
    .preview-footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; }
    @media (max-width: 960px) {
      .preview-grid-4 { grid-template-columns: repeat(2, 1fr); }
      .preview-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 781px) {
      .preview-hero-grid,
      .preview-cat-grid,
      .preview-grid-4,
      .preview-grid-3,
      .preview-author-grid,
      .preview-footer-grid { grid-template-columns: 1fr; }
      .preview-hero-grid { display: flex; flex-direction: column-reverse; }
    }
  </style>
</head>
<body>
  <div class="preview-toolbar">
    <span><strong>Narc Spotlight</strong> — Homepage &amp; Post Preview (Ready to sync to GitHub)</span>
    <div class="preview-toolbar__actions">
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/post-preview">View Post Template</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/page-preview">View Page Template</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/search-preview">View Search Template</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/category-preview">View Category Template</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/author-preview">View Author Template</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary" href="/blog-preview">View Blog Template</a>
      <a class="preview-toolbar__btn js-zip-download" href="/sagely-chic-repo.zip" download="sagely-chic-repo.zip">Download Repo Zip (.zip)</a>
      <a class="preview-toolbar__btn preview-toolbar__btn--secondary js-zip-download" href="/sagely-chic.zip" download="sagely-chic.zip">Download WP Theme Zip (.zip)</a>
    </div>
  </div>

  <!-- Header (parts/header.html) -->
  <header class="sagely-header">
    <div class="sagely-header__inner preview-flex">
      <p class="sagely-logo" style="margin:0"><a class="sagely-logo__link" href="/"><span class="sagely-logo__first">NARC</span><span class="sagely-logo__badge">SPOTLIGHT</span></a></p>
      <div class="sagely-header__controls preview-flex">
        <nav class="wp-block-navigation" aria-label="Primary">
          <ul class="wp-block-navigation__container">
            <li><a class="wp-block-navigation-item__content" href="https://dev.narcspotlight.xyz/category/healing-and-recovery/">Healing and recovery</a></li>
            <li><a class="wp-block-navigation-item__content" href="https://dev.narcspotlight.xyz/category/narc-tactic-exposed/">Narc tactic exposed</a></li>
            <li><a class="wp-block-navigation-item__content" href="https://dev.narcspotlight.xyz/category/spotting-the-narcissist/">Spotting the Narcissist</a></li>
            <li><a class="wp-block-navigation-item__content" href="https://dev.narcspotlight.xyz/category/surviving-the-toxic-cycle/">Surviving the Toxic Cycle</a></li>
            <li><a class="wp-block-navigation-item__content" href="#about-author">About Us</a></li>
            <li><a class="wp-block-navigation-item__content" href="https://dev.narcspotlight.xyz/contact-narc-spotlight/">Contact Us</a></li>
          </ul>
        </nav>
        <form role="search" method="get" action="/" class="wp-block-search__button-only wp-block-search__icon-button sagely-header-search wp-block-search">
          <div class="wp-block-search__inside-wrapper">
            <input class="wp-block-search__input" type="search" name="s" value="" placeholder="" aria-label="Search" />
            <button aria-label="Search" class="wp-block-search__button" type="button"></button>
          </div>
        </form>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero (patterns/hero.php) -->
    <section class="sagely-hero has-army-green-background-color has-white-color">
      <div class="sagely-hero__columns preview-hero-grid">
        <div>
          <h1 class="sagely-hero__title has-white-color has-hero-font-size">See the Patterns.<br>Trust Yourself Again.</h1>
          <p class="sagely-hero__lead has-white-color has-medium-font-size">Understand the patterns behind narcissistic relationships, recognise the tactics that keep you confused, and find your way back to trusting yourself. Through personal stories, practical guides and honest insights, Narc Spotlight helps you make sense of what you've experienced.</p>
          <div class="wp-block-button is-style-sagely-hard-shadow">
            <a class="wp-block-button__link wp-element-button has-ink-color has-taupe-gold-background-color" href="/blog/">Explore Narc Spotlight</a>
          </div>
        </div>
        <div class="sagely-hero__frame-wrap">
          <figure class="sagely-hero__photo">
            <img src="/assets/images/hero-narc-spotlight.jpg" alt="Reflective woman sitting beside a sunlit window" />
          </figure>
        </div>
      </div>
    </section>

    <!-- Category Showcase (patterns/category-showcase.php) -->
    <section id="where-to-start" class="sagely-categories has-white-background-color">
      <h2 class="sagely-categories__heading has-text-align-center has-ink-color has-x-large-font-size">Where Would You Like to Start?</h2>
      <div class="sagely-categories__grid preview-cat-grid">
        <div class="sagely-cat-card">
          <figure class="sagely-cat-card__image"><img src="/assets/images/cat-healing-recovery.jpg" alt="Healing &amp; Recovery collection" /></figure>
          <div class="wp-block-buttons"><div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link wp-element-button has-ink-color has-taupe-gold-background-color" href="https://dev.narcspotlight.xyz/category/healing-and-recovery/">Show Me More</a></div></div>
          <h3 class="sagely-cat-card__label has-ink-color has-large-font-size">Healing &amp; Recovery</h3>
        </div>
        <div class="sagely-cat-card">
          <figure class="sagely-cat-card__image"><img src="/assets/images/cat-narc-tactic-exposed.jpeg" alt="Narc Tactic Exposed collection" /></figure>
          <div class="wp-block-buttons"><div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link wp-element-button has-ink-color has-taupe-gold-background-color" href="https://dev.narcspotlight.xyz/category/narc-tactic-exposed/">Show Me More</a></div></div>
          <h3 class="sagely-cat-card__label has-ink-color has-large-font-size">Narc Tactic Exposed</h3>
        </div>
        <div class="sagely-cat-card">
          <figure class="sagely-cat-card__image"><img src="/assets/images/cat-surviving-toxic-cycle.jpeg" alt="Surviving The Toxic Cycle collection" /></figure>
          <div class="wp-block-buttons"><div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link wp-element-button has-ink-color has-taupe-gold-background-color" href="https://dev.narcspotlight.xyz/category/surviving-the-toxic-cycle/">Show Me More</a></div></div>
          <h3 class="sagely-cat-card__label has-ink-color has-large-font-size">Surviving The Toxic Cycle</h3>
        </div>
      </div>
    </section>

    <!-- Newsletter Signup Banner (patterns/newsletter-banner.php) -->
    <section class="sagely-newsletter has-white-background-color">
      <div class="sagely-newsletter__inner">
        <h2 class="sagely-newsletter__title has-ink-color has-x-large-font-size">LET'S MAKE SENSE OF WHAT YOU'VE BEEN THROUGH.</h2>
        <p class="sagely-newsletter__sub has-ink-color">✦ THOUGHTFUL INSIGHTS ON MANIPULATION, NARCISSISTIC RELATIONSHIPS AND THE JOURNEY BACK TO YOURSELF ✦</p>
        <form class="sagely-newsletter-form" action="#" method="post" novalidate>
          <input class="sagely-newsletter-form__input" type="text" name="name" placeholder="Name" aria-label="Name" />
          <input class="sagely-newsletter-form__input" type="email" name="email" placeholder="Email" aria-label="Email" required />
          <button class="sagely-newsletter-form__submit" type="submit">Get the Newsletter</button>
          <p class="sagely-newsletter-form__status" aria-live="polite"></p>
        </form>
      </div>
    </section>

    <!-- Featured Posts (patterns/featured-posts.php) -->
    <section class="sagely-loved-section has-white-background-color">
      <div class="sagely-loved-banner has-army-green-background-color has-white-color">
        <h2 class="has-white-color has-x-large-font-size" style="margin:0;">Posts You Would LOVE!!!</h2>
      </div>
      <div class="sagely-loved-frame">
        <div class="preview-grid-4">
          ${lovedPosts.map(renderPostCard).join('')}
        </div>
      </div>
    </section>

    <!-- Latest Posts (patterns/category-feed-latest.php) -->
    <div class="sagely-strip-header has-cream-background-color">
      <div class="sagely-strip-header__inner preview-flex">
        <h2 class="sagely-strip-header__title has-ink-color has-large-font-size">Latest<br>Posts</h2>
        <div class="sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/blog/">See<br>All</a></div>
      </div>
    </div>
    <section class="sagely-feed-section sagely-feed-section--latest has-white-background-color">
      <div class="sagely-feed-frame sagely-feed-frame--latest">
        <div class="preview-grid-3">
          ${latestPosts.map(renderPostCard).join('')}
        </div>
      </div>
    </section>

    <!-- Healing and recovery (patterns/category-feed-outfits.php) -->
    <div id="healing-recovery-feed" class="sagely-strip-header has-cream-background-color">
      <div class="sagely-strip-header__inner preview-flex">
        <h2 class="sagely-strip-header__title has-ink-color has-large-font-size">Healing and<br>recovery</h2>
        <div class="sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/category/healing-and-recovery/">See<br>All</a></div>
      </div>
    </div>
    <section class="sagely-feed-section has-white-background-color">
      <div class="sagely-feed-frame">
        <div class="preview-grid-3">
          ${outfitPosts.map(renderPostCard).join('')}
        </div>
      </div>
    </section>

    <!-- Narc Tactic Exposed (patterns/category-feed-style-guides.php) -->
    <div id="narc-tactic-exposed-feed" class="sagely-strip-header has-cream-background-color">
      <div class="sagely-strip-header__inner preview-flex">
        <h2 class="sagely-strip-header__title has-ink-color has-large-font-size">Narc Tactic<br>Exposed</h2>
        <div class="sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/category/narc-tactic-exposed/">See<br>All</a></div>
      </div>
    </div>
    <section class="sagely-feed-section has-white-background-color">
      <div class="sagely-feed-frame">
        <div class="preview-grid-3">
          ${styleGuidePosts.map(renderPostCard).join('')}
        </div>
      </div>
    </section>

    <!-- Surviving The Toxic Cycle (patterns/category-feed-trends.php) -->
    <div id="surviving-toxic-cycle-feed" class="sagely-strip-header has-cream-background-color">
      <div class="sagely-strip-header__inner preview-flex">
        <h2 class="sagely-strip-header__title has-ink-color has-large-font-size">Surviving The<br>Toxic Cycle</h2>
        <div class="sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/category/surviving-the-toxic-cycle/">See<br>All</a></div>
      </div>
    </div>
    <section class="sagely-feed-section has-white-background-color">
      <div class="sagely-feed-frame">
        <div class="preview-grid-3">
          ${trendPosts.map(renderPostCard).join('')}
        </div>
      </div>
    </section>

    <!-- Author Spotlight (patterns/author-spotlight.php) -->
    <section id="about-author" class="sagely-author-section has-cream-background-color">
      <div class="sagely-author-columns preview-author-grid">
        <div class="sagely-polaroid-stack">
          <div class="sagely-polaroid sagely-polaroid--top">
            <figure class="wp-block-image"><img src="/assets/images/author-sandra-selfie.jpg" alt="Sandra Iliya selfie portrait" /></figure>
          </div>
          <div class="sagely-polaroid sagely-polaroid--bottom">
            <figure class="wp-block-image"><img src="/assets/images/author-sandra-portrait.jpg" alt="Sandra Iliya smiling portrait" /></figure>
            <p class="sagely-polaroid-signature">Sandra Iliya</p>
          </div>
        </div>
        <div class="sagely-author__bio">
          <p class="sagely-author__eyebrow has-ink-color has-medium-font-size">MEET SANDRA</p>
          <h2 class="sagely-author__greeting has-army-green-color has-x-large-font-size">Well, hello!</h2>
          <p class="has-ink-color has-medium-font-size">I’m <strong>Sandra Iliya</strong>, and I spent almost two years in a coercive relationship that left me questioning things I had once been certain about.</p>
          <p class="has-ink-color has-medium-font-size">When I finally left, I had a lot to make sense of. The confusing behaviour, the control, and all the little things I hadn't fully recognised while I was living through them.</p>
          <p class="has-ink-color has-medium-font-size">That experience is part of why I started <strong>Narc Spotlight</strong>. It's where I write about narcissistic behaviour, the patterns behind toxic relationships, and what it takes to understand your experience and find your footing again.</p>
          <p class="has-ink-color has-medium-font-size">No judgement. No pretending these things are easy to figure out. Just honest stories, clear explanations, and a little more clarity along the way.</p>
          <p class="has-ink-color has-medium-font-size"><strong>I'm so glad you're here.</strong></p>
          <div class="wp-block-button is-style-sagely-hard-shadow">
            <a class="wp-block-button__link wp-element-button has-ink-color has-taupe-gold-background-color" href="/about-us/">Learn More About Sandra</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer (parts/footer.html) -->
  <footer id="footer" class="sagely-footer has-army-green-background-color has-white-color">
    <div class="sagely-footer__columns preview-footer-grid">
      <div>
        <p class="sagely-logo sagely-logo--inverted" style="margin:0"><a class="sagely-logo__link" href="/"><span class="sagely-logo__first">NARC</span><span class="sagely-logo__badge">SPOTLIGHT</span></a></p>
        <p class="sagely-footer__mission">Narc Spotlight exists for people seeking to understand narcissistic behaviour and the patterns behind toxic relationships. We cover narcissistic tactics, emotional manipulation, relationship dynamics, and the process of healing and rebuilding trust in yourself. Founded by Sandra Iliya, a writer whose work is informed by personal experience and a deep interest in understanding coercive relationships, every piece of content on this site is shaped by honest storytelling, careful observation, and a commitment to helping readers see things more clearly.</p>
      </div>
      <div>
        <h3 class="sagely-footer__heading">Useful Links</h3>
        <ul class="sagely-footer__links">
          <li><a href="/about-us/">About Us</a></li>
          <li><a href="/contact-narc-spotlight/">Contact Us</a></li>
          <li><a href="/privacy-policy/">Privacy Policy</a></li>
          <li><a href="/blog/">Blog</a></li>
          <li><a href="/dmca/">DMCA</a></li>
          <li><a href="/editorial-guidelines-policy/">Editorial Guidelines Policy</a></li>
          <li><a href="/terms-of-service/">Terms of Service</a></li>
        </ul>
      </div>
      <div>
        <h3 class="sagely-footer__heading">Let's Stay in Touch</h3>
        <div class="sagely-social-pills" style="display:flex;flex-direction:column;align-items:flex-start;gap:0.5rem;">
          <a class="wp-block-button__link wp-element-button" href="https://pin.it/7z5WK98LG" target="_blank" rel="noreferrer noopener">Pinterest</a>
          <a class="wp-block-button__link wp-element-button" href="mailto:contact@narcspotlight.xyz">Mail</a>
        </div>
      </div>
    </div>
    <p class="sagely-footer__factcheck">Every article on Narc Spotlight is fact-checked, reviewed for accuracy, and carefully proofread before it goes live!</p>
    <hr class="sagely-footer__divider" />
    <p class="sagely-footer__copyright">© 2026 Narc Spotlight | All Rights Reserved</p>
  </footer>
  <script src="/assets/js/header.js"></script>
  <script src="/assets/js/newsletter.js"></script>
  <script>
    document.querySelectorAll('.js-zip-download').forEach(function (link) {
      link.addEventListener('click', async function (e) {
        e.preventDefault();
        var href = link.getAttribute('href');
        var filename = link.getAttribute('download') || href.replace(/^\//, '');
        var originalText = link.textContent;
        link.textContent = 'Preparing .zip...';
        try {
          var res = await fetch(href, { cache: 'no-store' });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          var blob = await res.blob();
          var zipBlob = new Blob([blob], { type: 'application/zip' });
          var url = URL.createObjectURL(zipBlob);
          var a = document.createElement('a');
          a.href = url;
          a.download = filename;
          document.body.appendChild(a);
          a.click();
          a.remove();
          setTimeout(function () { URL.revokeObjectURL(url); }, 10000);
        } catch (err) {
          window.location.href = href;
        } finally {
          link.textContent = originalText;
        }
      });
    });
  </script>
</body>
</html>`;
}

function renderSinglePostPreviewHtml() {
  return renderPreviewHtml()
    .replace(
      /<main>[\s\S]*?<\/main>/,
      `<main class="sagely-inner-main sagely-single-main">
        <article class="sagely-single-article">
          <nav class="sagely-breadcrumbs" aria-label="Breadcrumb">
            <a href="/">Home</a>
            <span class="sagely-breadcrumbs__sep" aria-hidden="true">&raquo;</span>
            <a href="/category/surviving-the-toxic-cycle/">Surviving the Toxic Cycle</a>
            <span class="sagely-breadcrumbs__sep" aria-hidden="true">&raquo;</span>
            <span class="sagely-breadcrumbs__current">How to Silence a Narcissist with Just One Text</span>
          </nav>
          <h1 class="sagely-single-title">How to Silence a Narcissist with Just One Text</h1>
          <div class="sagely-single-meta">
            <time datetime="2026-07-07">July 7, 2026</time>
            <span class="sagely-single-meta__by">by</span>
            <a class="sagely-single-meta__author" href="/author/sandra-iliya/">Sandra Iliya</a>
          </div>
          <figure class="sagely-single-featured">
            <img src="/assets/images/cat-narc-tactic-exposed.jpeg" alt="How to Silence a Narcissist with Just One Text" />
          </figure>
          <div class="sagely-share-row" aria-label="Share this article">
            <a class="sagely-share-btn sagely-share-btn--facebook" href="#preview" aria-label="Share on Facebook">f</a>
            <a class="sagely-share-btn sagely-share-btn--pinterest" href="#preview" aria-label="Share on Pinterest">P</a>
            <a class="sagely-share-btn sagely-share-btn--x" href="#preview" aria-label="Share on X">X</a>
          </div>
          <div class="sagely-single-content">
            <p>Understanding <strong>narcissistic patterns</strong> gets much easier when you stop reacting to every provocation and start watching the cycle behind the words.</p>
            <h2>What Makes a Response Actually Work?</h2>
            <p>Instead of explaining yourself in paragraphs, look for replies that give the narcissist zero emotional fuel. Learn more in <a href="/category/healing-and-recovery/">Healing and Recovery</a>.</p>
            <ul>
              <li>Keep your message short, neutral, and impossible to argue with</li>
              <li>Avoid defending your intentions or justifying clear boundaries</li>
              <li>End the conversation once you have stated what will happen next</li>
            </ul>
          </div>
          <div class="sagely-post-footer-nav">
            <div class="sagely-post-footer-nav__row">
              <span class="sagely-post-footer-nav__icon" aria-hidden="true">&#128193;</span>
              <span class="sagely-post-footer-nav__links"><a href="/category/surviving-the-toxic-cycle/">Surviving the Toxic Cycle</a></span>
            </div>
            <div class="sagely-post-footer-nav__row">
              <span class="sagely-post-footer-nav__icon" aria-hidden="true">&lsaquo;</span>
              <a class="sagely-post-footer-nav__links" href="#preview">The Last Thing My Narcissistic Ex Controlled Was My Hope for Closure</a>
            </div>
            <div class="sagely-post-footer-nav__row">
              <span class="sagely-post-footer-nav__icon" aria-hidden="true">&rsaquo;</span>
              <a class="sagely-post-footer-nav__links" href="#preview">7 Subtle Ways Trauma Bonding Keeps You Questioning Yourself</a>
            </div>
          </div>
          <aside class="sagely-single-author-box">
            <figure class="sagely-single-author-box__photo">
              <img src="/assets/images/author-sandra-selfie.jpg" alt="Sandra Iliya" />
            </figure>
            <p class="sagely-single-author-box__bio"><strong>Sandra Iliya</strong> here, founder and Senior Editor of Narc Spotlight. After spending almost two years in a coercive relationship, I launched this site to help people recognise narcissistic behaviour, understand the patterns behind toxic relationships, and rebuild trust in themselves. <a href="/about-us/">Learn More!</a></p>
            <div class="sagely-single-author-box__socials">
              <a class="sagely-single-author-box__social-btn" href="https://pin.it/7z5WK98LG" target="_blank" rel="noopener noreferrer">P</a>
              <a class="sagely-single-author-box__social-btn" href="mailto:contact@narcspotlight.xyz">M</a>
            </div>
          </aside>
        </article>
        <section class="sagely-related-posts">
          <div class="sagely-related-posts__inner">
            <ul class="sagely-related-posts__list">
              <li><a href="#preview">The Last Thing My Narcissistic Ex Controlled Was My Hope for Closure</a></li>
              <li><a href="#preview">How Silent Treatment Trains You to Doubt Your Own Memory</a></li>
              <li><a href="#preview">Why Hoovers Happen Right When You Finally Feel Calm</a></li>
            </ul>
          </div>
        </section>
      </main>`
    )
    .replace('href="/post-preview">View Post Template</a>', 'href="/">View Homepage</a>');
}

function renderStandalonePagePreviewHtml() {
  return renderPreviewHtml()
    .replace(
      /<main>[\s\S]*?<\/main>/,
      `<main class="sagely-inner-main sagely-single-main sagely-page-main">
        <article class="sagely-single-article sagely-page-article">
          <h1 class="sagely-single-title sagely-page-title">Privacy Policy</h1>
          <div class="sagely-single-content sagely-page-content">
            <p>I’m Sandra Iliya, and Narc Spotlight is an independent publication. This page explains what happens to your information when you read the site, sign up for the newsletter, or write to me.</p>
            <p>If anything here is unclear, email me at <a href="mailto:contact@narcspotlight.xyz">contact@narcspotlight.xyz</a>.</p>
            <h2>When you write to me</h2>
            <p>The contact form asks for your name, email address, and message. I use those details solely to reply to you—writing in doesn’t add you to the newsletter.</p>
          </div>
        </article>
      </main>`
    )
    .replace('href="/page-preview">View Page Template</a>', 'href="/">View Homepage</a>');
}

function renderSearchPreviewHtml() {
  return renderPreviewHtml()
    .replace(
      /<main>[\s\S]*?<\/main>/,
      `<main class="sagely-search-main">
        <div class="sagely-search-header-card">
          <h1 class="wp-block-query-title sagely-search-title">Search Results for: Narcissist</h1>
        </div>
        <div class="wp-block-query sagely-search-query">
          <ul class="wp-block-post-template sagely-search-list">
            <li class="wp-block-post">
              <div class="wp-block-group sagely-search-card">
                <h2 class="wp-block-post-title sagely-search-card__title"><a href="/post-preview">How to Silence a Narcissist with Just One Text</a></h2>
                <div class="sagely-single-meta">
                  <time datetime="2026-12-10">December 10, 2026</time>
                  <span class="sagely-single-meta__by">by</span>
                  <a class="sagely-single-meta__author" href="#preview">Sandra Iliya</a>
                </div>
                <figure class="wp-block-post-featured-image sagely-search-card__featured">
                  <a href="/post-preview"><img src="/assets/images/cat-narc-tactic-exposed.jpeg" alt="How to Silence a Narcissist with Just One Text" /></a>
                </figure>
                <div class="wp-block-post-excerpt sagely-search-card__excerpt">
                  <p class="wp-block-post-excerpt__excerpt">Short, grounded responses that cut off circular arguments before they escalate, translated into real-world boundaries you can use right away.</p>
                </div>
                <div class="sagely-post-footer-nav__row sagely-search-card__cats">
                  <span class="sagely-post-footer-nav__icon" aria-hidden="true">&#128193;</span>
                  <span class="sagely-post-footer-nav__links"><a href="/category/narc-tactic-exposed/">Narc Tactic Exposed</a>, <a href="/category/surviving-the-toxic-cycle/">Surviving The Toxic Cycle</a></span>
                </div>
              </div>
            </li>
            <li class="wp-block-post">
              <div class="wp-block-group sagely-search-card">
                <h2 class="wp-block-post-title sagely-search-card__title"><a href="/post-preview">Rebuilding Self-Trust After a Coercive Relationship</a></h2>
                <div class="sagely-single-meta">
                  <time datetime="2026-12-06">December 6, 2026</time>
                  <span class="sagely-single-meta__by">by</span>
                  <a class="sagely-single-meta__author" href="#preview">Sandra Iliya</a>
                </div>
                <figure class="wp-block-post-featured-image sagely-search-card__featured">
                  <a href="/post-preview"><img src="/assets/images/cat-healing-recovery.jpg" alt="Rebuilding Self-Trust After a Coercive Relationship" /></a>
                </figure>
                <div class="wp-block-post-excerpt sagely-search-card__excerpt">
                  <p class="wp-block-post-excerpt__excerpt">The quiet daily habits that help you stop second-guessing your memory and feel steady in your own judgement again.</p>
                </div>
                <div class="sagely-post-footer-nav__row sagely-search-card__cats">
                  <span class="sagely-post-footer-nav__icon" aria-hidden="true">&#128193;</span>
                  <span class="sagely-post-footer-nav__links"><a href="/category/healing-and-recovery/">Healing and recovery</a></span>
                </div>
              </div>
            </li>
          </ul>
          <nav class="wp-block-query-pagination sagely-search-pagination" aria-label="Pagination">
            <div class="wp-block-query-pagination-numbers">
              <span aria-current="page" class="page-numbers current">1</span>
              <a class="page-numbers" href="#preview">2</a>
              <span class="page-numbers dots">&hellip;</span>
              <a class="page-numbers" href="#preview">12</a>
            </div>
            <a href="#preview" class="wp-block-query-pagination-next">Next <span class="wp-block-query-pagination-next-arrow is-arrow-arrow" aria-hidden="true">&rarr;</span></a>
          </nav>
        </div>
      </main>`
    )
    .replace('href="/search-preview">View Search Template</a>', 'href="/">View Homepage</a>');
}

function renderCategoryPreviewHtml() {
  return renderPreviewHtml()
    .replace(
      /<main>[\s\S]*?<\/main>/,
      `<main class="sagely-archive-main">
        <div class="sagely-archive-header">
          <div class="sagely-archive-header__inner">
            <h1 class="wp-block-query-title sagely-archive-header__title">Surviving the Toxic Cycle</h1>
          </div>
        </div>
        <div class="sagely-archive-section">
          <div class="wp-block-query sagely-archive-query">
            <div class="sagely-archive-frame">
              <div class="sagely-archive-grid preview-grid-3">
                <article class="sagely-post-card sagely-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-surviving-toxic-cycle.jpeg" alt="How to Break Free From the Intermittent Reinforcement Trap" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">How to Break Free From the Intermittent Reinforcement Trap</a></h2>
                  <time class="wp-block-post-date sagely-archive-card__date">December 10, 2026</time>
                  <div class="sagely-archive-card__excerpt">
                    <p>Why hot-and-cold affection keeps you anchored to a toxic relationship, and the clear steps that break the emotional loop.</p>
                  </div>
                </article>
                <article class="sagely-post-card sagely-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-narc-tactic-exposed.jpeg" alt="The Last Thing My Narcissistic Ex Controlled Was My Hope for Closure" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">The Last Thing My Narcissistic Ex Controlled Was My Hope for Closure</a></h2>
                  <time class="wp-block-post-date sagely-archive-card__date">September 16, 2026</time>
                  <div class="sagely-archive-card__excerpt">
                    <p>When waiting for an honest apology keeps you stuck, real closure begins the day you stop negotiating your reality.</p>
                  </div>
                </article>
                <article class="sagely-post-card sagely-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-healing-recovery.jpg" alt="7 Subtle Ways Trauma Bonding Keeps You Questioning Yourself" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">7 Subtle Ways Trauma Bonding Keeps You Questioning Yourself</a></h2>
                  <time class="wp-block-post-date sagely-archive-card__date">July 3, 2026</time>
                  <div class="sagely-archive-card__excerpt">
                    <p>Recognizing the quiet psychological hooks behind blame-shifting, silent treatment, and sudden periods of warmth.</p>
                  </div>
                </article>
              </div>
            </div>
            <nav class="wp-block-query-pagination sagely-archive-pagination" aria-label="Pagination">
              <div class="wp-block-query-pagination-numbers">
                <span aria-current="page" class="page-numbers current">1</span>
                <a class="page-numbers" href="#preview">2</a>
              </div>
              <a href="#preview" class="wp-block-query-pagination-next">Next</a>
            </nav>
          </div>
        </div>
      </main>`
    )
    .replace('href="/category-preview">View Category Template</a>', 'href="/">View Homepage</a>');
}

function renderAuthorPreviewHtml() {
  return renderPreviewHtml()
    .replace(
      /<main>[\s\S]*?<\/main>/,
      `<main class="sagely-archive-main sagely-author-archive-main">
        <header class="sagely-author-archive-header">
          <div class="sagely-author-archive-header__inner">
            <figure class="sagely-author-archive-header__avatar">
              <img src="/assets/images/author-sandra-selfie.jpg" alt="Sandra Iliya" />
            </figure>
            <h1 class="sagely-author-archive-header__name">Sandra Iliya</h1>
            <p class="sagely-author-archive-header__email">
              <a href="mailto:contact@narcspotlight.xyz">contact@narcspotlight.xyz</a>
            </p>
            <p class="sagely-author-archive-header__bio">Sandra Iliya here, founder and Senior Editor of Narc Spotlight. After spending almost two years in a coercive relationship, I launched this site to help people recognise narcissistic behaviour, understand the patterns behind toxic relationships, and rebuild trust in themselves.</p>
          </div>
        </header>
        <div class="sagely-archive-section">
          <div class="wp-block-query sagely-archive-query">
            <div class="sagely-archive-frame">
              <div class="sagely-archive-grid preview-grid-3">
                <article class="sagely-post-card sagely-archive-card sagely-author-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-narc-tactic-exposed.jpeg" alt="8 Ways to Protect Your Peace Without Questioning Your Reality" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">8 Ways to Protect Your Peace Without Questioning Your Reality</a></h2>
                </article>
                <article class="sagely-post-card sagely-archive-card sagely-author-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-healing-recovery.jpg" alt="10 Things You Should Stop Feeling Guilty About After Leaving" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">10 Things You Should Stop Feeling Guilty About After Leaving</a></h2>
                </article>
                <article class="sagely-post-card sagely-archive-card sagely-author-archive-card">
                  <figure class="wp-block-post-featured-image sagely-archive-card__image">
                    <a href="/post-preview"><img src="/assets/images/cat-surviving-toxic-cycle.jpeg" alt="12 Things Survivors Wish They Had Recognized Sooner" style="aspect-ratio:16/10;" /></a>
                  </figure>
                  <h2 class="wp-block-post-title sagely-archive-card__title"><a href="/post-preview">12 Things Survivors Wish They Had Recognized Sooner</a></h2>
                </article>
              </div>
            </div>
            <nav class="wp-block-query-pagination sagely-archive-pagination" aria-label="Pagination">
              <div class="wp-block-query-pagination-numbers">
                <span aria-current="page" class="page-numbers current">1</span>
                <a class="page-numbers" href="#preview">2</a>
                <a class="page-numbers" href="#preview">3</a>
                <a class="page-numbers" href="#preview">4</a>
                <span class="page-numbers dots">&hellip;</span>
                <a class="page-numbers" href="#preview">12</a>
              </div>
              <a href="#preview" class="wp-block-query-pagination-next">Next</a>
            </nav>
          </div>
        </div>
      </main>`
    )
    .replace('href="/author-preview">View Author Template</a>', 'href="/">View Homepage</a>');
}

function renderBlogPreviewHtml() {
  return renderCategoryPreviewHtml()
    .replace('Surviving the Toxic Cycle</h1>', 'Blogs</h1>')
    .replace('href="/">View Homepage</a>', 'href="/category-preview">View Category Template</a>')
    .replace('href="/blog-preview">View Blog Template</a>', 'href="/">View Homepage</a>');
}

const server = http.createServer((req, res) => {
  const urlPath = (req.url || '/').split('?')[0];

  if (urlPath === '/' || urlPath === '/index.html') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderPreviewHtml());
    return;
  }

  if (urlPath === '/post-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderSinglePostPreviewHtml());
    return;
  }

  if (urlPath === '/page-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderStandalonePagePreviewHtml());
    return;
  }

  if (urlPath === '/search-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderSearchPreviewHtml());
    return;
  }

  if (urlPath === '/category-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderCategoryPreviewHtml());
    return;
  }

  if (urlPath === '/author-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderAuthorPreviewHtml());
    return;
  }

  if (urlPath === '/blog-preview') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderBlogPreviewHtml());
    return;
  }

  if (urlPath === '/wp-json/sagely-chic/v1/subscribe' && req.method === 'POST') {
    let body = '';
    req.on('data', (chunk) => {
      body += chunk;
    });
    req.on('end', () => {
      let parsed = {};
      try {
        parsed = JSON.parse(body || '{}');
      } catch (e) {
        parsed = {};
      }
      const email = String(parsed.email || '').trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        res.writeHead(400, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ success: false, message: 'Please enter a valid email address.' }));
        return;
      }
      res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(
        JSON.stringify({
          success: true,
          title: 'Thank you!',
          message: 'You have successfully joined our subscriber list.',
        })
      );
    });
    return;
  }

  if (urlPath === '/sagely-chic.zip' || urlPath === '/sagely-chic-repo.zip') {
    const filePath = path.join(__dirname, urlPath.slice(1));
    if (fs.existsSync(filePath)) {
      const stat = fs.statSync(filePath);
      res.writeHead(200, {
        'Content-Type': 'application/zip',
        'Content-Length': stat.size,
        'Content-Disposition': `attachment; filename="${urlPath.slice(1)}"`,
        'X-Content-Type-Options': 'nosniff',
        'Cache-Control': 'no-store',
      });
      fs.createReadStream(filePath).pipe(res);
      return;
    }
  }

  const safePath = path.normalize(urlPath).replace(/^(\.\.[/\\])+/, '');
  const fullPath = path.join(__dirname, safePath);
  if (fullPath.startsWith(__dirname) && fs.existsSync(fullPath) && fs.statSync(fullPath).isFile()) {
    const ext = path.extname(fullPath);
    res.writeHead(200, { 'Content-Type': MIME_TYPES[ext] || 'application/octet-stream' });
    fs.createReadStream(fullPath).pipe(res);
    return;
  }

  res.writeHead(404, { 'Content-Type': 'text/plain' });
  res.end('Not found');
});

server.listen(PORT, HOST, () => {
  console.log(`Sagely Chic live GitHub baseline preview running at http://${HOST}:${PORT}`);
});
