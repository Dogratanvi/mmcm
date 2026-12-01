<script setup>
import { onMounted, onBeforeUnmount } from 'vue'
import '../css/home.css'
import { runHomePageScripts } from '../js/home-animations.js'

let cleanup = null

onMounted(() => {
    cleanup = runHomePageScripts()
})

onBeforeUnmount(() => {
    cleanup?.()
})
</script>

<template>
<div id="root">
    
    <svg aria-hidden="true" data-kid="1" data-name="hidden SVG sprite of brand logo glyphs" height="0"
      style="position:absolute" width="0">
      <defs>
        <symbol id="v6-mark" viewbox="0 0 74 70">
          <path
            d="M18.2847 41.5815V63.2541C18.2847 63.2541 18.2823 63.2541 18.2798 63.2517V66.2154C19.2825 66.7698 20.3172 67.2773 21.3766 67.733V64.9196C21.3643 64.9146 21.352 64.9072 21.3372 64.9023V44.6364L25.5352 48.8345V57.8612H25.5599V69.2285C26.5699 69.5192 27.5973 69.7631 28.6394 69.9626V67.3512C28.6222 67.3487 28.6049 67.3438 28.5901 67.3413V51.8894L33.1355 56.4348L35.2937 58.5929L37.4518 56.4348L42.0613 51.8253V69.9405C43.0936 69.7384 44.1135 69.4921 45.1162 69.2014V48.7729L49.3143 44.5748V64.8728C49.3143 64.8728 49.3044 64.8777 49.2995 64.8801V67.6936C50.349 67.2378 51.3714 66.7353 52.3692 66.1834V37.2012L35.2937 54.2766L18.2773 37.2603V41.5791L18.2823 41.584L18.2847 41.5815Z">
          </path>
          <path
            d="M56.5704 25.8141V63.4535C60.7906 60.268 64.289 56.1439 66.7378 51.3595C68.2135 48.4771 69.3099 45.3532 69.9504 42.047C70.3791 39.8371 70.5959 37.5656 70.5959 35.2966H68.0312C68.0312 37.403 67.8292 39.5094 67.4326 41.5592C66.2722 47.5508 63.5031 52.9018 59.6253 57.1959V18.4429L56.5704 21.4978L35.2969 42.7713L37.455 44.9294L56.5679 25.8165L56.5704 25.8141Z">
          </path>
          <path
            d="M67.4273 20.6773C65.1805 15.7574 61.8053 11.3598 57.5629 7.90828C51.2979 2.80855 43.3896 0 35.2965 0C15.8338 0 0 15.8338 0 35.2965C0 45.2324 4.12659 54.2197 10.7562 60.64C11.8082 61.6599 12.9242 62.6158 14.0969 63.5003V60.2162C14.0969 60.2162 14.0895 60.2113 14.0871 60.2088V37.3832L14.0969 37.3931V33.0743L14.0871 33.0645V25.8805L33.1384 44.9318L35.2965 47.09L37.4547 44.9318L35.2965 42.7737L14.0871 21.5593L11.0322 18.5044V57.2426C5.7723 51.4334 2.56218 43.732 2.56218 35.2941C2.56465 17.2479 17.2479 2.56465 35.2965 2.56465C48.2405 2.56465 59.8787 10.3374 65.1065 21.7786L67.4273 20.6773Z">
          </path>
          <path d="M68.4674 28.1545L64.3975 36.8192L73.9367 36.0135L68.4674 28.1545Z"></path>
        </symbol>
      </defs>
    </svg>
    <div class="v6 relative overflow-hidden" data-kid="2" data-name="page layout container">
      <div aria-hidden="true" class="mobile-car-progress">
        <img alt=""  :src="'/images/mmcm/car-3d.png'" />
      </div>
      <!-- 01 HERO -->
      <section aria-labelledby="v6-h1" class="hero-section relative h-[860px] overflow-hidden bg-[var(--n)] text-white"
        data-kid="2-1" data-name="hero section with dark background">
        <img alt="Grapple crane lifting an end-of-life car inside a vehicle recycling plant"
          class="hero-img absolute inset-0 h-full w-full object-cover" data-kid="2-1-1"
          data-name="hero background image of recycling crane" decoding="async" loading="lazy"
           :src="'/images/mmcm/hero-crane.jpg'" style="object-position:center 30%" />
        <div aria-hidden="true" class="absolute inset-0" data-kid="2-1-2" data-name="hero vertical gradient overlay"
          style="background:linear-gradient(180deg,rgba(12,27,46,.82) 0%,rgba(12,27,46,.62) 40%,rgba(12,27,46,.7) 70%,rgba(12,27,46,.96) 100%)">
        </div>
        <div aria-hidden="true" class="absolute inset-0" data-kid="2-1-3" data-name="hero radial vignette overlay"
          style="background:radial-gradient(60% 55% at 50% 52%,rgba(12,27,46,.55),rgba(12,27,46,0))"></div>
        <header class="relative z-[45] border-b border-white/15" data-kid="2-1-4" data-name="main navigation bar">
          <div class="mx-auto flex h-[88px] max-w-[1440px] items-center justify-between pl-[160px] pr-16"
            data-kid="2-1-4-1" data-name="page header layout row">
            <a aria-label="MMCM home" data-kid="2-1-4-1-1" data-name="site logo home link" href="/"><img
                alt="MMCM, Meta Materials Circular Markets" data-kid="2-1-4-1-1-1" data-name="MMCM logo image"
                decoding="async" loading="lazy"  :src="'/images/mmcm/mmcm-logo.svg'"
                style="width:178px;height:48px" /></a>
            <nav aria-label="Primary" class="desktop-nav flex items-center gap-9 text-[1rem] font-medium text-white/85"
              data-kid="2-1-4-1-2" data-name="primary navigation link group">
              <a class="hover:text-white" data-kid="2-1-4-1-2-1" data-name="navigation link: What We Build"
                href="/what-we-build">What We Build</a><a class="hover:text-white" data-kid="2-1-4-1-2-2"
                data-name="navigation link: Ecosystem" href="/ecosystem">Ecosystem</a><a class="hover:text-white"
                data-kid="2-1-4-1-2-3" data-name="navigation link: Why MMCM" href="/why-mmcm">Why MMCM</a><a
                class="hover:text-white" data-kid="2-1-4-1-2-4" data-name="navigation link: Insights"
                href="/insights">Insights</a><a class="hover:text-white" data-kid="2-1-4-1-2-5"
                data-name="navigation link: Careers" href="/careers">Careers</a><a class="hover:text-white"
                data-kid="2-1-4-1-2-6" data-name="navigation link: Contact" href="/contact">Contact</a>
            </nav>
            <a class="desktop-cta btn b-blue" data-kid="2-1-4-1-3" data-name="partner call-to-action button"
              href="/partner" style="height:48px;padding:0 22px;font-size:1rem">Partner with MMCM <i
                class="ph-bold ph-arrow-up-right" data-kid="2-1-4-1-3-1"
                data-name="outlined arrow-up-right icon"></i></a>
            <details class="mobile-menu">
              <summary aria-label="Open or close the main navigation">
                <i aria-hidden="true" class="ph-bold ph-list"></i>
              </summary>
              <nav aria-label="Mobile primary">
                <a href="/what-we-build">What We Build</a>
                <a href="/ecosystem">Ecosystem</a>
                <a href="/why-mmcm">Why MMCM</a>
                <a href="/insights">Insights</a>
                <a href="/careers">Careers</a>
                <a href="/contact">Contact</a>
                <a class="mobile-partner-link" href="/partner">Partner with MMCM</a>
              </nav>
            </details>
          </div>
        </header>
        <div class="hero-content wrap relative flex h-[772px] flex-col items-center justify-center pb-10 text-center"
          data-kid="2-1-5" data-name="hero content block">
          <h1 class="hc t-h1 max-w-[1000px] pb-2 text-white" data-kid="2-1-5-1" data-name="hero headline" id="v6-h1">
            Laying
            the Foundation to India's Circular Economy</h1>
          <p class="hc mt-7 max-w-[700px] whitespace-nowrap text-[1.125rem] text-white" data-kid="2-1-5-2"
            data-name="hero lead subtitle">
            Connecting materials, markets, technology, and stakeholders to unlock value.</p>
          <p class="hc t-body mt-5 max-w-[760px] text-white/75" data-kid="2-1-5-3"
            data-name="hero description paragraph">We are building the systems that enable resources to remain in
            circulation, markets to operate with greater transparency, and sustainable action to create measurable
            economic value. Starting with automotive circularity, we connect the physical and digital infrastructure
            required to move India towards a more circular, resource-efficient future.</p>
          <div class="hc hero-btns mt-11 flex items-center gap-4" data-kid="2-1-5-4"
            data-name="primary call-to-action row">
            <a class="btn b-blue" data-kid="2-1-5-4-1" data-name="explore call-to-action button"
              href="/what-we-build">Explore What We Build <i class="ph-bold ph-arrow-right" data-kid="2-1-5-4-1-1"
                data-name="outlined arrow-right icon"></i></a>
            <a class="btn b-line-w" data-kid="2-1-5-4-2" data-name="partner call-to-action button with outline border"
              href="/partner">Partner with MMCM <i class="ph-bold ph-arrow-right" data-kid="2-1-5-4-2-1"
                data-name="outlined arrow-right icon"></i></a>
          </div>
        </div>
      </section>
      <!-- 02 PROBLEM -->
      <section aria-labelledby="v6-h2" class="relative bg-white" data-kid="2-2"
        data-name="circular economy problem statement section">
        <div class="wrap grid grid-cols-12 items-center gap-14 py-[128px]" data-kid="2-2-1"
          data-name="problem section layout row">
          <div class="col-span-5" data-kid="2-2-1-1" data-name="problem section text column">
            <h2 class="t-h2 rise gt g-d" data-kid="2-2-1-1-1" data-name="section headline" id="v6-h2">Circularity Needs
              Infrastructure and Systems. We are Building That.</h2>
            <p class="t-lead mt-8 border-l-[3px] border-[var(--b)] pl-5" data-kid="2-2-1-1-2"
              data-name="lead callout statement">Value is created when materials, information and markets can move
              together.</p>
            <p class="t-body mt-7 text-[var(--m)]" data-kid="2-2-1-1-3" data-name="problem paragraph">Recovering a
              resource is only the beginning. For circularity to work at scale, stakeholders need transparent markets,
              reliable data, common standards and trusted mechanisms through which value can move.</p>
            <p class="t-body mt-4 text-[var(--m)]" data-kid="2-2-1-1-4" data-name="problem conclusion paragraph">MMCM
              brings these layers together, creating the connective infrastructure for circular markets.</p>
          </div>
          <div class="unmask col-span-7 h-[600px] overflow-hidden rounded-[var(--r)]" data-kid="2-2-1-2"
            data-name="problem image reveal container">
            <img alt="Recovered engines and automotive parts stacked in a dismantling workshop. Photo by Pexels"
              class="h-full w-full object-cover" data-kid="2-2-1-2-1" data-name="recovered parts workshop photo"
              decoding="async" loading="lazy"
              src="https://images.pexels.com/photos/16135855/pexels-photo-16135855.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1100&amp;q=80" />
          </div>
        </div>
      </section>
      <!-- 03 WHAT WE BUILD -->
      <section aria-labelledby="v6-h3" class="relative overflow-hidden text-white" data-kid="2-3"
        data-name="what we build section with dark background" style="background:#0C1B2E">
        <div aria-hidden="true" class="grid-w absolute inset-0" data-kid="2-3-1" data-name="decorative grid overlay"
          style="mask-image:linear-gradient(180deg,#000,transparent 85%);-webkit-mask-image:linear-gradient(180deg,#000,transparent 85%)">
        </div>
        <div aria-hidden="true" class="absolute right-[-200px] top-[-260px] h-[620px] w-[820px] rounded-full"
          data-kid="2-3-2" data-name="decorative radial gradient glow"
          style="background:radial-gradient(closest-side,rgba(68,121,245,.28),rgba(68,121,245,0))"></div>
        <div class="wrap relative py-[128px]" data-kid="2-3-3" data-name="section content wrapper">
          <div class="flex items-end justify-between gap-10" data-kid="2-3-3-1"
            data-name="section heading and link row">
            <h2 class="t-h2 rise gt g-l" data-kid="2-3-3-1-1" data-name="section headline" id="v6-h3">What We Build</h2>
            <div class="mb-2 max-w-[420px]" data-kid="2-3-3-1-2" data-name="section sidebar copy block">
              <p class="t-lead text-white/85" data-kid="2-3-3-1-2-1" data-name="section lead text">Infrastructure for
                circular markets to operate, scale and create value.</p>
              <a class="lnk mt-5" data-kid="2-3-3-1-2-2" data-name="learn more link with arrow" href="/what-we-build"
                style="color:#8FB0FA; padding-top: 20px">Explore What We Build <i class="ph-bold ph-arrow-right"
                  data-kid="2-3-3-1-2-2-1" data-name="outlined arrow-right icon"></i></a>
            </div>
          </div>
          <ol class="cards-in mt-10 grid grid-cols-3 gap-6" data-kid="2-3-3-2" data-name="three pillar cards list">
            <li class="pillar flex flex-col justify-evenly rounded-[var(--r)] border p-10" data-kid="2-3-3-2-1"
              data-name="market infrastructure pillar card"
              style="border-color:rgba(255,255,255,.12);background:rgba(255,255,255,.03)">
              <div class="flex items-start justify-between" data-kid="2-3-3-2-1-1" data-name="pillar card icon-row">
                <!-- <img alt="" class="ico -ml-3 -mt-3" data-kid="2-3-3-2-1-1-1" data-name="market infrastructure icon art"
                  decoding="async" loading="lazy"  :src="'/images/mmcm/v6/market.png'" /> -->
                <span class="mono text-[4.5rem] font-semibold text-white/70" data-kid="2-3-3-2-1-1-2"
                  data-name="pillar card index number">01</span>
              </div>
              <h3 class="t-h3 text-white mb-3" data-kid="2-3-3-2-1-2"
                data-name="pillar card title: Market Infrastructure">Market<br> Infrastructure</h3>
              <p class="t-body text-white/65" data-kid="2-3-3-2-1-3" data-name="pillar card description">Creating
                efficient pathways for circular value.</p>
              <a class="lnk" data-kid="2-3-3-2-1-4" data-name="market infrastructure learn-more link"
                href="/what-we-build/market-infrastructure" style="color:#8FB0FA">Explore Market Infrastructure <i
                  class="ph-bold ph-arrow-right" data-kid="2-3-3-2-1-4-1" data-name="outlined arrow-right icon"></i></a>
            </li>
            <li class="pillar flex flex-col justify-evenly rounded-[var(--r)] border p-10" data-kid="2-3-3-2-2"
              data-name="digital trust pillar card"
              style="border-color:rgba(255,255,255,.12);background:rgba(255,255,255,.03)">
              <div class="flex items-start justify-between" data-kid="2-3-3-2-2-1" data-name="pillar card icon-row">
                <!-- <img alt="" class="ico -ml-3 -mt-3" data-kid="2-3-3-2-2-1-1" data-name="digital trust icon art"
                  decoding="async" loading="lazy"  :src="'/images/mmcm/v6/trust.png'" /> -->
                <span class="mono text-[4.5rem] font-semibold text-white/70" data-kid="2-3-3-2-2-1-2"
                  data-name="pillar card index number">02</span>
              </div>
              <h3 class="t-h3 text-white mb-3" data-kid="2-3-3-2-2-2"
                data-name="pillar card title: Digital Trust Infrastructure">Digital Trust Infrastructure</h3>
              <p class="t-body text-white/65" data-kid="2-3-3-2-2-3" data-name="pillar card description">Making
                circular activity traceable and verifiable.</p>
              <a class="lnk" data-kid="2-3-3-2-2-4" data-name="digital trust learn-more link"
                href="/what-we-build/digital-trust-infrastructure" style="color:#8FB0FA; padding-top: 20px">Explore
                Digital Trust
                Infrastructure <i class="ph-bold ph-arrow-right" data-kid="2-3-3-2-2-4-1"
                  data-name="outlined arrow-right icon"></i></a>
            </li>
            <li class="pillar flex flex-col justify-evenly rounded-[var(--r)] border p-10" data-kid="2-3-3-2-3"
              data-name="standards and methodologies pillar card"
              style="border-color:rgba(255,255,255,.12);background:rgba(255,255,255,.03)">
              <div class="flex items-start justify-between" data-kid="2-3-3-2-3-1" data-name="pillar card icon-row">
                <!-- <img alt="" class="ico -ml-3 -mt-3" data-kid="2-3-3-2-3-1-1" data-name="standards icon art"
                  decoding="async" loading="lazy"  :src="'/images/mmcm/v6/standards.png'" /> -->
                <span class="mono text-[4.5rem] font-semibold text-white/70" data-kid="2-3-3-2-3-1-2"
                  data-name="pillar card index number">03</span>
              </div>
              <h3 class="t-h3 text-white mb-3" data-kid="2-3-3-2-3-2"
                data-name="pillar card title: Standards and Methodologies">Standards &amp; Methodologies</h3>
              <p class="t-body text-white/65" data-kid="2-3-3-2-3-3" data-name="pillar card description">Creating a
                common language for trusted circular markets.</p>
              <a class="lnk" data-kid="2-3-3-2-3-4" data-name="standards learn-more link"
                href="/what-we-build/standards-and-methodologies" style="color:#8FB0FA; padding-top: 20px">Explore
                Standards &amp;
                Methodologies <i class="ph-bold ph-arrow-right" data-kid="2-3-3-2-3-4-1"
                  data-name="outlined arrow-right icon"></i></a>
            </li>
          </ol>
        </div>
      </section>
      <!-- 04 CAPABILITIES BENTO -->
      <section aria-labelledby="v6-h4" class="relative bg-[var(--wash)]" data-kid="2-4"
        data-name="capabilities bento grid section">
        <div class="wrap py-[128px]" data-kid="2-4-1" data-name="section content wrapper">
          <div class="capabilities-heading grid grid-cols-12 items-end gap-10" data-kid="2-4-1-1"
            data-name="section heading and CTA row">
            <h2 class="t-h2 rise gt g-d col-span-9" data-kid="2-4-1-1-1" data-name="section headline" id="v6-h4">Putting
              circular economy infrastructure to work across the automotive value chain</h2>
            <a class="btn b-blue col-span-3 mb-2" data-kid="2-4-1-1-2" data-name="explore capabilities CTA button"
              href="/capabilities">Explore Our Capabilities <i class="ph-bold ph-arrow-right" data-kid="2-4-1-1-2-1"
                data-name="outlined arrow-right icon"></i></a>
          </div>
          <div class="bento cards-in mt-16" data-kid="2-4-1-2" data-name="capabilities bento grid">
            <a class="tile t1 text-white" data-kid="2-4-1-2-1" data-name="large capability tile: Vehicle Retirement"
              href="/capabilities/vehicle-retirement">
              <img alt="Vehicle owner handing over car keys at a registered scrappage centre in India"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-1-2-1"
                data-name="vehicle scrappage handover photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-handover.jpg'" style="object-position:center 35%" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-1-3"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-1-1" data-name="tile text block">
                <span class="tile-kicker" data-kid="2-4-1-2-1-1-1" data-name="tile product tag label">DIGIELV &amp;
                  MOTTOFLIP</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-1-1-2" data-name="tile card title">Vehicle Retirement &amp;
                  Market Enablement</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-1-1-3" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 max-w-[380px] text-white/85" data-kid="2-4-1-2-1-1-4"
                  data-name="tile description text">Connecting vehicle owners with the formal scrappage ecosystem.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-1-1-5" data-name="tile learn-more link">Explore
                  DigiELV &amp; MottoFlip <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-1-1-5-1"
                    data-name="outlined arrow-right icon" style="color:#8FB0FA"></i></span>
              </div>
            </a>
            <a class="tile t2" data-kid="2-4-1-2-2" data-name="capability tile: RVSF Operations"
              href="/capabilities/rvsf-operations">
              <img alt="Technician dismantling an engine at a vehicle scrapping facility in India"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-2-2-1"
                data-name="engine dismantling technician photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-tech.jpg'" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-2-4"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-2-1" data-name="tile text column">
                <span class="tile-kicker" data-kid="2-4-1-2-2-3-1" data-name="tile product tag label">AUTOLOOP</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-2-1-1" data-name="tile card title">RVSF Operations &amp;
                  Enablement</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-2-1-2" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 max-w-[440px] text-white/85" data-kid="2-4-1-2-2-1-3"
                  data-name="tile description text">Digitising the operational backbone of vehicle recycling.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-2-1-4" data-name="tile learn-more link">Explore
                  AutoLoop <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-2-1-4-1"
                    data-name="outlined arrow-right icon" style="color:#8FB0FA"></i></span>
              </div>
            </a>
            <a class="tile t3 text-white" data-kid="2-4-1-2-3" data-name="capability tile: EPR Marketplace"
              href="/capabilities/epr-marketplace">
              <img alt="Workers sorting recovered steel scrap at a recycling yard in India"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-3-1"
                data-name="steel scrap sorting background photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-epr.jpg'" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-3-2"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-3-7" data-name="tile text block">
                <span class="tile-kicker" data-kid="2-4-1-2-3-8" data-name="tile product tag label">EPR
                  MARKETPLACE</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-3-3" data-name="tile card title">EPR Market &amp; Compliance
                  Support</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-3-4" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 text-white/85" data-kid="2-4-1-2-3-5" data-name="tile description text">Connecting
                  compliant supply with producer obligations.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-3-6" data-name="tile learn-more link">Explore EPR
                  Marketplace <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-3-6-1"
                    data-name="outlined arrow-right icon" style="color:#8FB0FA"></i></span>
              </div>
            </a>
            <a class="tile t4 text-white" data-kid="2-4-1-2-4" data-name="capability tile: Components Market"
              href="/capabilities/components">
              <img alt="Quality inspector checking a reconditioned car part in an Indian auto parts warehouse"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-4-1-1-1"
                data-name="qc inspector photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-inspector.jpg'" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-4-5"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-4-1" data-name="tile text block">
                <span class="tile-kicker" data-kid="2-4-1-2-4-6" data-name="tile product tag label">REUSABLE
                  COMPONENTS</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-4-2" data-name="tile card title">Reusable Components Market
                  Enablement</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-4-7" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 text-white/85" data-kid="2-4-1-2-4-3" data-name="tile description text">Developing
                  standards and infrastructure ensuring quality parts reach the end user.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-4-4" data-name="tile learn-more link">Explore
                  Components <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-4-4-1"
                    data-name="outlined arrow-right icon" style="color:#8FB0FA"></i></span>
              </div>
            </a>
            <a class="tile t5" data-kid="2-4-1-2-5" data-name="capability tile: dMRV" href="/capabilities/dmrv">
              <img alt="Analyst reviewing emissions data dashboards in a Bengaluru office"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-5-2-1"
                data-name="emissions analyst photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-analyst.jpg'" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-5-3"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-5-1" data-name="tile text column">
                <span class="tile-kicker" data-kid="2-4-1-2-5-4" data-name="tile product tag label">DMRV</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-5-1-1" data-name="tile card title">dMRV &amp; Carbon Project
                  Development</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-5-1-2" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 max-w-[480px] text-white/85" data-kid="2-4-1-2-5-1-3"
                  data-name="tile description text">Developing carbon projects supported by digital Measurement,
                  Reporting, and Verification.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-5-1-4" data-name="tile learn-more link">Explore
                  dMRV <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-5-1-4-1"
                    data-name="outlined arrow-right icon" style="color:#8FB0FA"></i></span>
              </div>
            </a>
            <a class="tile t6" data-kid="2-4-1-2-6" data-name="capability tile: CAFE Compliance"
              href="/capabilities/cafe">
              <img alt="Automotive compliance manager with a tablet in a Mumbai car showroom"
                class="ph-img absolute inset-0 h-full w-full object-cover" data-kid="2-4-1-2-6-1-1"
                data-name="compliance manager photo" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/p-exec.jpg'" />
              <div aria-hidden="true" class="tile-shade" data-kid="2-4-1-2-6-3"
                data-name="dark bottom-to-top image overlay"></div>
              <div class="tile-content" data-kid="2-4-1-2-6-2" data-name="tile text column">
                <span class="tile-kicker" data-kid="2-4-1-2-6-4" data-name="tile product tag label">CAFE
                  COMPLIANCE</span>
                <h3 class="t-h3 mt-4" data-kid="2-4-1-2-6-2-1" data-name="tile card title">CAFE Compliance &amp;
                  Market Intelligence</h3>
                <span class="rule mt-5" data-kid="2-4-1-2-6-2-2" data-name="tile decorative divider rule"></span>
                <p class="t-sm mt-4 max-w-[480px] text-white/85" data-kid="2-4-1-2-6-2-3"
                  data-name="tile description text">Supporting automotive businesses for evolving fuel-efficiency
                  obligations.</p>
                <span class="lnk mt-5 text-white" data-kid="2-4-1-2-6-2-4" data-name="tile learn-more link">Explore CAFE
                  <i class="ph-bold ph-arrow-right" data-kid="2-4-1-2-6-2-4-1" data-name="outlined arrow-right icon"
                    style="color:#8FB0FA"></i></span>
              </div>
            </a>
          </div>
        </div>
      </section>
      <!-- 05 ECOSYSTEM -->
      <section aria-labelledby="v6-h5" class="relative bg-white" data-kid="2-5" data-name="circular ecosystem section">
        <div class="wrap grid grid-cols-12 items-center gap-10 py-[112px]" data-kid="2-5-1"
          data-name="section layout row">
          <div class="col-span-5" data-kid="2-5-1-1" data-name="ecosystem text column">
            <h2 class="t-h2 rise gt g-d" data-kid="2-5-1-1-1" data-name="section headline" id="v6-h5">Connecting the
              Circular Economy Ecosystem</h2>
            <p class="t-body mt-8 text-[var(--m)]" data-kid="2-5-1-1-2" data-name="ecosystem description paragraph">MMCM
              brings together OEMs, dealers, Registered Vehicle Scrapping Facilities, customers, government and carbon
              buyers through shared infrastructure, data and market linkages. Each participant retains its role, while
              MMCM provides the systems that help the ecosystem operate as a connected whole.</p>
            <div class="mt-10 flex items-center gap-4" data-kid="2-5-1-1-3" data-name="ecosystem CTA row">
              <a class="btn b-blue" data-kid="2-5-1-1-3-1" data-name="explore ecosystem CTA button"
                href="/ecosystem">Explore Our Ecosystem <i class="ph-bold ph-arrow-right" data-kid="2-5-1-1-3-1-1"
                  data-name="outlined arrow-right icon"></i></a>
              <button aria-pressed="false"
                class="orb-toggle btn border-[1.5px] bg-white text-[var(--n)] hover:border-[var(--b)]"
                data-dynamic="true" data-kid="2-5-1-1-3-2" data-name="animation pause/resume toggle button"
                data-reason="icon and label text swapped by script to reflect orbit run state"
                style="height:56px;padding:0 20px;border-color:rgba(12,27,46,.18)" type="button"><i
                  class="ph-fill ph-pause text-[1.125rem]" data-dynamic="true" data-kid="2-5-1-1-3-2-1"
                  data-name="pause/play icon" data-reason="icon class replaced by script on toggle"></i><span
                  data-dynamic="true" data-kid="2-5-1-1-3-2-2" data-name="toggle button label text"
                  data-reason="text replaced by script when user toggles">Pause</span></button>
            </div>
          </div>
          <div class="col-span-7 flex justify-center orbit-stage" data-kid="2-5-1-2"
            data-name="ecosystem visual stage container">
            <div aria-label="Ecosystem participants" class="orbit relative" data-kid="2-5-1-2-1"
              data-name="orbit ecosystem participants list" role="list" style="width:620px;height:680px">
              <svg aria-hidden="true" class="absolute inset-0" data-dynamic="true" data-kid="2-5-1-2-1-1"
                data-name="decorative orbit SVG with rotating arc"
                data-reason="orbit arc group rotation transform driven by rAF script" height="680" viewbox="0 0 620 680"
                width="620">
                <circle cx="310" cy="330" fill="#F3F6FC" r="300"></circle>
                <circle cx="310" cy="330" fill="none" r="240" stroke="rgba(12,27,46,.14)" stroke-width="2"></circle>
                <circle cx="310" cy="330" fill="none" r="152" stroke="rgba(68,121,245,.35)" stroke-dasharray="4 8"
                  stroke-width="1.5"></circle>
                <g stroke="rgba(68,121,245,.25)" stroke-width="1.5">
                  <line x1="310" x2="310" y1="330" y2="90"></line>
                  <line x1="310" x2="517.8" y1="330" y2="210"></line>
                  <line x1="310" x2="517.8" y1="330" y2="450"></line>
                  <line x1="310" x2="310" y1="330" y2="570"></line>
                  <line x1="310" x2="102.2" y1="330" y2="450"></line>
                  <line x1="310" x2="102.2" y1="330" y2="210"></line>
                </g>
                <g class="orb-g" style="transform-origin:310px 330px">
                  <circle cx="310" cy="330" fill="none" opacity=".9" r="240" stroke="#4479F5"
                    stroke-dasharray="190 1400" stroke-dashoffset="190" stroke-linecap="round" stroke-width="4">
                  </circle>
                  <circle cx="550" cy="330" fill="#4479F5" opacity=".2" r="20"></circle>
                  <circle cx="550" cy="330" fill="#4479F5" r="11"></circle>
                  <circle cx="550" cy="330" fill="#fff" r="4"></circle>
                </g>
              </svg>
              <div class="absolute flex items-center justify-center rounded-full bg-[var(--n)]" data-kid="2-5-1-2-1-2"
                data-name="orbit center MMCM medallion"
                style="left:226px;top:246px;width:168px;height:168px;box-shadow:0 0 0 12px rgba(12,27,46,.06),0 24px 50px -20px rgba(12,27,46,.6)">
                <svg aria-label="MMCM" data-kid="2-5-1-2-1-2-1" data-name="MMCM white logo mark" fill="#fff" height="80"
                  role="img" width="84">
                  <use href="#v6-mark"></use>
                </svg>
              </div>
              <a class="node" data-kid="2-5-1-2-1-3" data-name="orbit node: OEMs" href="/ecosystem#oems" role="listitem"
                style="left:310px;top:90px"><span class="disc" data-kid="2-5-1-2-1-3-1"
                  data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-3-1-1" data-name="OEMs icon image"
                    decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/oems.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-3-2" data-name="orbit node label: OEMs">OEMs</span></a>
              <a class="node" data-kid="2-5-1-2-1-4" data-name="orbit node: Dealers" href="/ecosystem#dealers"
                role="listitem" style="left:517.8px;top:210px"><span class="disc" data-kid="2-5-1-2-1-4-1"
                  data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-4-1-1" data-name="Dealers icon image"
                    decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/dealers.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-4-2" data-name="orbit node label: Dealers">Dealers</span></a>
              <a class="node" data-kid="2-5-1-2-1-5" data-name="orbit node: RVSFs" href="/ecosystem#rvsfs"
                role="listitem" style="left:517.8px;top:450px"><span class="disc" data-kid="2-5-1-2-1-5-1"
                  data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-5-1-1" data-name="RVSFs icon image"
                    decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/rvsfs.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-5-2" data-name="orbit node label: RVSFs">RVSFs</span></a>
              <a class="node" data-kid="2-5-1-2-1-6" data-name="orbit node: Customers" href="/ecosystem#customers"
                role="listitem" style="left:310px;top:570px"><span class="disc" data-kid="2-5-1-2-1-6-1"
                  data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-6-1-1"
                    data-name="Customers icon image" decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/customers.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-6-2" data-name="orbit node label: Customers">Customers</span></a>
              <a class="node" data-kid="2-5-1-2-1-7" data-name="orbit node: Government" href="/ecosystem#government"
                role="listitem" style="left:102.2px;top:450px"><span class="disc" data-kid="2-5-1-2-1-7-1"
                  data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-7-1-1"
                    data-name="Government icon image" decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/government.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-7-2" data-name="orbit node label: Government">Government</span></a>
              <a class="node" data-kid="2-5-1-2-1-8" data-name="orbit node: Carbon Buyers"
                href="/ecosystem#carbon-buyers" role="listitem" style="left:102.2px;top:210px"><span class="disc"
                  data-kid="2-5-1-2-1-8-1" data-name="orbit node icon disc"><img alt="" data-kid="2-5-1-2-1-8-1-1"
                    data-name="Carbon Buyers icon image" decoding="async" loading="lazy"
                     :src="'/images/mmcm/v6/carbon.png'" /></span><span class="lbl"
                  data-kid="2-5-1-2-1-8-2" data-name="orbit node label: Carbon Buyers">Carbon Buyers</span></a>
            </div>
          </div>
        </div>
      </section>
      <!-- 06 WHY MMCM -->
      <section aria-labelledby="v6-h6" class="relative bg-[var(--wash)] pb-[60px]" data-kid="2-6"
        data-name="why MMCM stats section">
        <div class="wrap-c pt-[120px] pb-[120px]" data-kid="2-6-1" data-name="stats section header block">
          <div class="grid grid-cols-12 gap-12" data-kid="2-6-1-1" data-name="headline and description grid">
            <div class="col-span-6" data-kid="2-6-1-1-1" data-name="headline column">
              <h2 class="t-h2 rise gt g-d" data-kid="2-6-1-1-1-1" data-name="section headline" id="v6-h6">Why MMCM</h2>
              <p class="t-lead mt-6 max-w-[520px]" data-kid="2-6-1-1-1-2" data-name="section lead text">We understand
                how to build and operate infrastructure at scale.</p>
            </div>
            <div class="col-span-6 self-end" data-kid="2-6-1-1-2" data-name="description and CTA column">
              <p class="t-body text-[var(--m)]" data-kid="2-6-1-1-2-1" data-name="section description paragraph">MMCM
                combines market infrastructure, operational technology and traceability across a growing automotive
                circularity ecosystem. From government-authorised market infrastructure to live participation across
                dealers and scrapping facilities, our work is designed to turn circularity from an idea into an
                operating market.</p>
              <a class="btn b-navy mt-8 mb-10" data-kid="2-6-1-1-2-2" data-name="discover MMCM CTA button"
                href="/about">Discover MMCM <i class="ph-bold ph-arrow-right" data-kid="2-6-1-1-2-2-1"
                  data-name="outlined arrow-right icon"></i></a>
            </div>
          </div>
        </div>
        <div class="wind mt-10" data-kid="2-6-2" data-name="milestone path visual stage">
          <div class="wstop s1" data-kid="2-6-2-1" data-name="stat stop 01: Trades">
            <div class="stone" data-kid="2-6-2-1-1" data-name="milestone stone label MMCM-01"><span class="cap mono"
                data-kid="2-6-2-1-1-1" data-name="milestone stone cap: MMCM">MMCM</span><span class="no mono"
                data-kid="2-6-2-1-1-2" data-name="milestone stone number 01">01</span></div>
            <div class="mt-4" data-kid="2-6-2-1-2" data-name="stat value block">
              <p class="t-stat gt g-d" data-kid="2-6-2-1-2-1" data-name="stat figure: over 200000 trades">2,00,000+</p>
              <p class="t-h4 mt-2" data-kid="2-6-2-1-2-2" data-name="stat label: Trades">Trades</p>
              <p class="t-cap mt-1 text-[var(--m)]" data-kid="2-6-2-1-2-3"
                data-name="stat caption: trades over two years">Executed on DigiELV over the last two years.</p>
            </div>
          </div>
          <div class="wstop s2" data-kid="2-6-2-2" data-name="stat stop 02: States + UTs">
            <div class="mb-4" data-kid="2-6-2-2-1" data-name="stat value block">
              <p class="t-stat gt g-d" data-kid="2-6-2-2-1-1" data-name="stat figure: 35 states">35</p>
              <p class="t-h4 mt-2" data-kid="2-6-2-2-1-2" data-name="stat label: States + UTs">States + UTs</p>
              <p class="t-cap mt-1 text-[var(--m)]" data-kid="2-6-2-2-1-3"
                data-name="stat caption: India market participation">Market participation spanning across India.</p>
            </div>
            <div class="stone" data-kid="2-6-2-2-2" data-name="milestone stone label MMCM-02"><span class="cap mono"
                data-kid="2-6-2-2-2-1" data-name="milestone stone cap: MMCM">MMCM</span><span class="no mono"
                data-kid="2-6-2-2-2-2" data-name="milestone stone number 02">02</span></div>
          </div>
          <div class="wstop s3" data-kid="2-6-2-3" data-name="stat stop 03: RVSFs">
            <div class="stone" data-kid="2-6-2-3-1" data-name="milestone stone label MMCM-03"><span class="cap mono"
                data-kid="2-6-2-3-1-1" data-name="milestone stone cap: MMCM">MMCM</span><span class="no mono"
                data-kid="2-6-2-3-1-2" data-name="milestone stone number 03">03</span></div>
            <div class="mt-4" data-kid="2-6-2-3-2" data-name="stat value block">
              <p class="t-stat gt g-d" data-kid="2-6-2-3-2-1" data-name="stat figure: over 110 RVSFs">110+</p>
              <p class="t-h4 mt-2" data-kid="2-6-2-3-2-2" data-name="stat label: RVSFs">RVSFs</p>
              <p class="t-cap mt-1 text-[var(--m)]" data-kid="2-6-2-3-2-3" data-name="stat caption: connected RVSFs">
                Connected to MMCM's wider ecosystem.</p>
            </div>
          </div>
          <div class="wstop s4" data-kid="2-6-2-4" data-name="stat stop 04: Dealers">
            <div class="mb-4" data-kid="2-6-2-4-1" data-name="stat value block">
              <p class="t-stat gt g-d" data-kid="2-6-2-4-1-1" data-name="stat figure: over 300 dealers">300+</p>
              <p class="t-h4 mt-2" data-kid="2-6-2-4-1-2" data-name="stat label: Dealers Connected">Dealers Connected
              </p>
              <p class="t-cap mt-1 text-[var(--m)]" data-kid="2-6-2-4-1-3"
                data-name="stat caption: retail ecosystem reach">Extending circularity into the automotive retail
                ecosystem.</p>
            </div>
            <div class="stone" data-kid="2-6-2-4-2" data-name="milestone stone label MMCM-04"><span class="cap mono"
                data-kid="2-6-2-4-2-1" data-name="milestone stone cap: MMCM">MMCM</span><span class="no mono"
                data-kid="2-6-2-4-2-2" data-name="milestone stone number 04">04</span></div>
          </div>
          <div class="wstop s5" data-kid="2-6-2-5" data-name="stat stop 05: Vehicles Under Traceability">
            <div class="stone" data-kid="2-6-2-5-1" data-name="milestone stone label MMCM-05"><span class="cap mono"
                data-kid="2-6-2-5-1-1" data-name="milestone stone cap: MMCM">MMCM</span><span class="no mono"
                data-kid="2-6-2-5-1-2" data-name="milestone stone number 05">05</span></div>
            <div class="mt-4" data-kid="2-6-2-5-2" data-name="stat value block">
              <p class="t-stat gt g-d" data-kid="2-6-2-5-2-1" data-name="stat figure: over 100000 vehicles">1,00,000+</p>
              <p class="t-h4 mt-2" data-kid="2-6-2-5-2-2" data-name="stat label: Vehicles Under Traceability">Vehicles
                Under Traceability*</p>
              <p class="t-cap mt-1 text-[var(--m)]" data-kid="2-6-2-5-2-3"
                data-name="stat caption: vehicle-level evidence">Building evidence at vehicle level.</p>
            </div>
          </div>
        </div>
      </section>
      <!-- 07 VALUE -->
      <section aria-labelledby="v6-h7" class="relative bg-white" data-kid="2-7" data-name="value chain section">
        <div class="wrap-r py-[128px]" data-kid="2-7-1" data-name="section layout wrapper">
          <div class="grid grid-cols-12 gap-12" data-kid="2-7-1-1" data-name="value section heading row">
            <div class="col-span-7" data-kid="2-7-1-1-1" data-name="headline column">
              <h2 class="t-h2 rise gt g-d" data-kid="2-7-1-1-1-1" data-name="section headline" id="v6-h7">Turning
                Circular Action into Measurable Value</h2>
              <p class="t-lead mt-6" data-kid="2-7-1-1-1-2" data-name="section lead text">From recovered resources to
                new economic opportunities.</p>
            </div>
            <div class="col-span-5 self-end" data-kid="2-7-1-1-2" data-name="description and CTA column">
              <p class="t-body text-[var(--m)]" data-kid="2-7-1-1-2-1" data-name="section description paragraph">
                Circularity becomes scalable when responsible action also creates value. MMCM helps develop
                methodologies to measure, quantify, and generate environmental assets.</p>
              <a class="btn b-navy mt-8" data-kid="2-7-1-1-2-2" data-name="discover value CTA button" href="/value">See
                How We Create Value <i class="ph-bold ph-arrow-right" data-kid="2-7-1-1-2-2-1"
                  data-name="outlined arrow-right icon"></i></a>
            </div>
          </div>
          <ol aria-label="Value stages" class="steps relative mt-20 grid grid-cols-5 items-end gap-4" data-kid="2-7-1-2"
            data-name="value stage steps list">
            <li class="step" data-kid="2-7-1-2-1" data-name="value step 01: Sustainable Action">
              <span class="mono absolute left-5 top-5 text-[.8125rem] font-semibold text-[var(--b)]"
                data-kid="2-7-1-2-1-1" data-name="step index number 01">01</span><img alt="" data-kid="2-7-1-2-1-2"
                data-name="sustainable action icon art" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/action.png'" />
              <p class="t-h4 mt-5" data-kid="2-7-1-2-1-3" data-name="step title: Sustainable Action">Sustainable <br />
                Action
              </p>
            </li>
            <li class="step" data-kid="2-7-1-2-2" data-name="value step 02: Verified Data"><span
                class="mono absolute left-5 top-5 text-[.8125rem] font-semibold text-[var(--b)]" data-kid="2-7-1-2-2-1"
                data-name="step index number 02">02</span><img alt="" data-kid="2-7-1-2-2-2"
                data-name="verified data icon art" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/data.png'" />
              <p class="t-h4 mt-5" data-kid="2-7-1-2-2-3" data-name="step title: Verified Data">Verified <br /> Data</p>
            </li>
            <li class="step" data-kid="2-7-1-2-3" data-name="value step 03: Environmental Value">
              <span class="mono absolute left-5 top-5 text-[.8125rem] font-semibold text-[var(--b)]"
                data-kid="2-7-1-2-3-1" data-name="step index number 03">03</span><img alt="" data-kid="2-7-1-2-3-2"
                data-name="environmental value icon art" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/env.png'" />
              <p class="t-h4 mt-5" data-kid="2-7-1-2-3-3" data-name="step title: Environmental Value">Environmental
                Value</p>
            </li>
            <li class="step" data-kid="2-7-1-2-4" data-name="value step 04: Market Transaction">
              <span class="mono absolute left-5 top-5 text-[.8125rem] font-semibold text-[var(--b)]"
                data-kid="2-7-1-2-4-1" data-name="step index number 04">04</span><img alt="" data-kid="2-7-1-2-4-2"
                data-name="market transaction icon art" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/txn.png'" />
              <p class="t-h4 mt-5" data-kid="2-7-1-2-4-3" data-name="step title: Market Transaction">Market <br />
                Transaction
              </p>
            </li>
            <li class="step" data-kid="2-7-1-2-5" data-name="value step 05: Economic Reward (highlighted)"
              style="background:#0C1B2E;border-color:#0C1B2E;color:#fff"><span
                class="mono absolute left-5 top-5 text-[.8125rem] font-semibold text-[#8FB0FA]" data-kid="2-7-1-2-5-1"
                data-name="step index number 05">05</span><img alt="" data-kid="2-7-1-2-5-2"
                data-name="economic reward icon art" decoding="async" loading="lazy"
                 :src="'/images/mmcm/v6/reward.png'" />
              <p class="t-h4 mt-5 mb-3" data-kid="2-7-1-2-5-3" data-name="step title: Economic Reward">Economic
                <br />Reward
              </p>
              <span
                class="mt-auto inline-flex h-9 items-center gap-2 rounded-[10px] bg-[var(--b)] px-3 text-[.875rem] font-semibold"
                data-kid="2-7-1-2-5-4" data-name="value created badge"><i class="ph-bold ph-trend-up"
                  data-kid="2-7-1-2-5-4-1" data-name="trend-up arrow icon"></i>Value created</span>
            </li>
          </ol>
          <div aria-hidden="true" class="mt-6 h-[6px] overflow-hidden rounded-full bg-[var(--wash)]" data-kid="2-7-1-3"
            data-name="value progress fill track">
            <div class="v-fill h-full w-full rounded-full" data-kid="2-7-1-3-1" data-name="animated value fill bar"
              style="background:linear-gradient(90deg,#BFD2FC,#4479F5 70%,#0C1B2E)"></div>
          </div>
        </div>
      </section>
      <!-- 08 RESILIENCE -->
      <section aria-labelledby="v6-h8" class="relative h-[640px] overflow-hidden text-white" data-kid="2-8"
        data-name="resource resilience hero section" style="background:#0C1B2E">
        <img alt="Steel recycling plant in India at dawn with conveyors carrying shredded vehicle metal"
          class="r-img absolute inset-0 h-full w-full object-cover" data-kid="2-8-1"
          data-name="resilience section background image" decoding="async" loading="lazy"
           :src="'/images/mmcm/v6/p-resil.jpg'"
          style="object-position:center 40%;transform-origin:center bottom" />
        <div aria-hidden="true" class="absolute inset-x-0 top-0 h-[180px]" data-kid="2-8-2"
          data-name="top fade gradient mask"
          style="background:linear-gradient(180deg,rgba(255,255,255,.55),rgba(255,255,255,0))"></div>
        <div aria-hidden="true" class="absolute inset-0" data-kid="2-8-3" data-name="bottom darken gradient mask"
          style="background:linear-gradient(180deg,rgba(12,27,46,0) 0%,rgba(12,27,46,.18) 30%,rgba(12,27,46,.62) 55%,rgba(12,27,46,.92) 78%,#0C1B2E 100%)">
        </div>
        <div class="wrap-r relative flex h-full flex-col justify-end pb-[120px]" data-kid="2-8-4"
          data-name="resilience content block">
          <div class="grid grid-cols-12 items-end gap-10" data-kid="2-8-4-1" data-name="content grid">
            <div class="col-span-7" data-kid="2-8-4-1-1" data-name="headline column">
              <h2 class="t-h2 rise gt g-l" data-kid="2-8-4-1-1-1" data-name="section headline" id="v6-h8">Strengthening
                India's Resource Resilience</h2>
              <p class="t-lead mt-6 text-white" data-kid="2-8-4-1-1-2" data-name="section lead text">Keeping valuable
                resources in circulation for longer.</p>
            </div>
            <div class="glass rise col-span-5 rounded-[var(--r)] p-8" data-kid="2-8-4-1-2"
              data-name="glass card with logo and description">
              <svg aria-hidden="true" data-kid="2-8-4-1-2-1" data-name="MMCM light-blue logo mark" fill="#8FB0FA"
                height="30" width="32">
                <use href="#v6-mark"></use>
              </svg>
              <p class="t-body mt-5 text-white/90" data-kid="2-8-4-1-2-2"
                data-name="resource resilience description text">By keeping recyclable materials traceable and
                compliant, MMCM contributes towards resource resilience and FOREX outflow reduction.</p>
            </div>
          </div>
        </div>
      </section>
      <!-- 09 CLOSING + FOOTER -->
      <section aria-labelledby="v6-h9" class="relative flex min-h-[760px] flex-col overflow-hidden text-white"
        data-kid="2-9" data-name="closing CTA and footer section" style="background:#0C1B2E">
        <div aria-hidden="true" class="grid-w absolute inset-0" data-kid="2-9-1" data-name="decorative grid overlay"
          style="mask-image:linear-gradient(180deg,transparent,#000 25%,transparent 75%);-webkit-mask-image:linear-gradient(180deg,transparent,#000 25%,transparent 75%)">
        </div>
        <div class="wrap-r relative flex flex-col items-center pt-[40px] text-center" data-kid="2-9-2"
          data-name="closing CTA block">
          <h2 class="t-h2 rise max-w-[980px]" data-kid="2-9-2-1" data-name="closing headline" id="v6-h9">Let us achieve
            a future where <span class="gt" data-kid="2-9-2-1-1" data-name="gradient highlighted headline phrase"
              style="background-image:linear-gradient(100deg,#FFFFFF,#4479F5)">every resource has another life</span>
          </h2>
          <div class="mt-11 flex items-center gap-8" data-kid="2-9-2-2" data-name="closing CTA row">
            <a class="btn b-blue" data-kid="2-9-2-2-1" data-name="get in touch CTA button" href="/contact">Get in Touch
              <i class="ph-bold ph-arrow-right" data-kid="2-9-2-2-1-1" data-name="outlined arrow-right icon"></i></a>
            <a class="lnk text-[1.0625rem] hover:text-[var(--b)]" data-kid="2-9-2-2-2" data-name="discover MMCM link"
              href="/about" style="color:#fff">Discover MMCM <i class="ph-bold ph-arrow-right" data-kid="2-9-2-2-2-1"
                data-name="outlined arrow-right icon"></i></a>
          </div>
        </div>
        <footer class="wrap-r relative mt-auto w-full pt-[88px]" data-kid="2-9-3" data-name="footer block">
          <div class="grid grid-cols-12 gap-10 border-t pb-12 pt-12" data-kid="2-9-3-1"
            data-name="footer top content grid" style="border-color:rgba(255,255,255,.12)">
            <div class="col-span-4" data-kid="2-9-3-1-1" data-name="brand and social column">
              <img alt="MMCM, Meta Materials Circular Markets" data-kid="2-9-3-1-1-1" data-name="MMCM footer logo image"
                decoding="async" loading="lazy"  :src="'/images/mmcm/mmcm-logo.svg'"
                style="width:200px;height:54px" />
              <div class="mt-8 flex gap-3" data-kid="2-9-3-1-1-2" data-name="social link row">
                <a aria-label="LinkedIn"
                  class="flex size-11 items-center justify-center rounded-[var(--ri)] bg-white/10 text-[1.25rem] hover:bg-[var(--b)]"
                  data-kid="2-9-3-1-1-2-1" data-name="LinkedIn social link" href="https://www.linkedin.com/"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-linkedin"
                    viewBox="0 0 16 16">
                    <path
                      d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z" />
                  </svg></a>
                <a aria-label="Facebook"
                  class="flex size-11 items-center justify-center rounded-[var(--ri)] bg-white/10 text-[1.25rem] hover:bg-[var(--b)]"
                  data-kid="2-9-3-1-1-2-2" data-name="Facebook social link" href="https://www.facebook.com/"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook"
                    viewBox="0 0 16 16">
                    <path
                      d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                  </svg></a>
                <a aria-label="Instagram"
                  class="flex size-11 items-center justify-center rounded-[var(--ri)] bg-white/10 text-[1.25rem] hover:bg-[var(--b)]"
                  data-kid="2-9-3-1-1-2-3" data-name="Instagram social link" href="https://www.instagram.com/"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-instagram" viewBox="0 0 16 16">
                    <path
                      d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
                  </svg></a>
                <a aria-label="YouTube"
                  class="flex size-11 items-center justify-center rounded-[var(--ri)] bg-white/10 text-[1.25rem] hover:bg-[var(--b)]"
                  data-kid="2-9-3-1-1-2-4" data-name="YouTube social link" href="https://www.youtube.com/"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-youtube"
                    viewBox="0 0 16 16">
                    <path
                      d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z" />
                  </svg></a>
              </div>
            </div>
            <nav aria-label="Footer" class="col-span-3" data-kid="2-9-3-1-2" data-name="footer navigation column">
              <!-- <p class="t-cap font-semibold" data-kid="2-9-3-1-2-1" data-name="footer heading: Navigation">Navigation
              </p> -->
              <div class="t-sm mt-4 grid grid-cols-2 gap-x-6 text-white/70" data-kid="2-9-3-1-2-2"
                data-name="footer navigation link grid">
                <a class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-1"
                  data-name="footer nav link: What We Build" href="/what-we-build">What We Build</a><a
                  class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-2"
                  data-name="footer nav link: Ecosystem" href="/ecosystem">Ecosystem</a><a
                  class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-3"
                  data-name="footer nav link: Why MMCM" href="/why-mmcm">Why MMCM</a><a
                  class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-4"
                  data-name="footer nav link: Insights" href="/insights">Insights</a><a
                  class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-5"
                  data-name="footer nav link: Careers" href="/careers">Careers</a><a
                  class="flex h-9 items-center hover:text-white" data-kid="2-9-3-1-2-2-6"
                  data-name="footer nav link: Contact" href="/contact">Contact</a>
              </div>
            </nav>
            <div class="col-span-5" data-kid="2-9-3-1-3" data-name="contact and newsletter column">
              <!-- <p class="t-cap font-semibold" data-kid="2-9-3-1-3-1" data-name="footer heading: Contact and Newsletter">
                Contact and newsletter</p> -->
              <a class="mt-3 inline-flex items-center gap-3 text-[1.75rem] font-semibold tracking-[-.02em] hover:text-[var(--b)]"
                data-kid="2-9-3-1-3-2" data-name="email contact link" href="mailto:info@mmcm.in"><i
                  class="ph-bold ph-envelope-simple text-[1.5rem] text-[var(--b)]" data-kid="2-9-3-1-3-2-1"
                  data-name="email envelope icon"></i>info@mmcm.in</a>
              <form class="mt-5" data-kid="2-9-3-1-3-3" data-name="newsletter signup form" onsubmit="return false">
                <label class="sr-only" data-kid="2-9-3-1-3-3-1" data-name="hidden newsletter label" for="v6-news">Email
                  address</label>
                <div
                  class="flex h-[56px] items-center gap-2 rounded-[var(--r)] p-1.5 focus-within:ring-2 focus-within:ring-[var(--b)]"
                  data-kid="2-9-3-1-3-3-2" data-name="newsletter input and submit row"
                  style="background:rgba(255,255,255,.07);box-shadow:inset 0 1px 2px rgba(0,0,0,.35),0 0 0 1px rgba(255,255,255,.12)">
                  <input
                    class="h-full min-w-0 flex-1 bg-transparent px-3 text-[1rem] text-white outline-none placeholder:text-white/55"
                    data-kid="2-9-3-1-3-3-2-1" data-name="newsletter email input field" id="v6-news"
                    placeholder="name@company.com" type="email" />
                  <button
                    class="h-full rounded-[var(--ri)] bg-[var(--b)] px-6 text-[.9375rem] font-semibold text-white hover:bg-[var(--bl)]"
                    data-kid="2-9-3-1-3-3-2-2" data-name="newsletter subscribe button" type="submit">Subscribe</button>
                </div>
              </form>
            </div>
          </div>
          <div class="t-cap flex items-center justify-between border-t py-7 text-white/60" data-kid="2-9-3-2"
            data-name="footer bottom bar" style="border-color:rgba(255,255,255,.12)">
            <div class="flex items-center gap-8" data-kid="2-9-3-2-1" data-name="copyright and legal links block">
              <p data-kid="2-9-3-2-1-1" data-name="footer copyright notice">© 2026 Meta Materials Circular Markets</p>
              <nav aria-label="Legal" class="flex gap-6" data-kid="2-9-3-2-1-2" data-name="legal links list"><a
                  class="hover:text-white" data-kid="2-9-3-2-1-2-1" data-name="privacy policy link"
                  href="/privacy">Privacy</a><a class="hover:text-white" data-kid="2-9-3-2-1-2-2"
                  data-name="terms of service link" href="/terms">Terms</a></nav>
            </div>
            <div class="flex items-center gap-8" data-kid="2-9-3-2-2" data-name="credit and back-to-top block">
              <p data-kid="2-9-3-2-2-1" data-name="agency credit line">Powered by <a
                  class="font-semibold text-white hover:text-[var(--b)]" data-kid="2-9-3-2-2-1-1"
                  data-name="agency credit link: PulsePlay Digital" href="https://pulseplaydigital.com/">PulsePlay
                  Digital</a></p>
              <a class="inline-flex h-10 items-center gap-2 rounded-[var(--ri)] px-4 text-white hover:bg-white/10"
                data-kid="2-9-3-2-2-2" data-name="back to top link" href="#v6-h1"
                style="box-shadow:0 0 0 1px rgba(255,255,255,.25)">Back to top <i class="ph-bold ph-arrow-up"
                  data-kid="2-9-3-2-2-2-1" data-name="outlined arrow-up icon"></i></a>
            </div>
          </div>
        </footer>
      </section>
      <!-- ROAD (built by script) + CAR -->
      <div aria-hidden="true" class="groad" data-dynamic="true" data-kid="2-10"
        data-name="scrubbed glass road strip (built by script)"
        data-reason="width/height/maskImage set to fresh values computed by script on load and resize"></div>
      <svg aria-hidden="true" class="gsvg" data-dynamic="true" data-kid="2-11"
        data-name="scroll progress road SVG (built by script)"
        data-reason="path d and width/height/viewBox attributes recomputed by script from section geometry">
        <defs>
          <filter height="120%" id="v6-sh" width="120%" x="-10%" y="-10%">
            <fegaussianblur stddeviation="10"></fegaussianblur>
          </filter>
          <mask id="v6-ring" maskunits="userSpaceOnUse">
            <path class="rp" fill="none" stroke="#fff" stroke-width="90"></path>
            <path class="rp" fill="none" stroke="#000" stroke-width="84"></path>
          </mask>
        </defs>
        <path class="rp" fill="none" filter="url(#v6-sh)" stroke="rgba(12,27,46,.10)" stroke-width="92"
          style="mix-blend-mode:multiply"></path>
        <rect class="ringrect" fill="rgba(255,255,255,.85)" mask="url(#v6-ring)" x="0" y="0"></rect>
        <path class="rp" fill="none" stroke="rgba(68,121,245,.28)" stroke-width="80" style="opacity:.0"></path>
        <path class="rp" fill="none" id="v6-path" stroke="rgba(68,121,245,.8)" stroke-dasharray="14 18"
          stroke-width="2.5"></path>
      </svg>
      <div aria-hidden="true" class="v6-rig" data-dynamic="true" data-kid="2-12"
        data-name="scroll-following car rig (positioned by script)"
        data-reason="transform translate/rotate rewritten each scroll frame by script">
        <div class="tag inline-flex h-9 items-center gap-2 rounded-[8px] bg-[#0C1B2E] px-3 text-white"
          data-dynamic="true" data-kid="2-12-1" data-name="car section indicator tag"
          data-reason="index number and section name text rewritten by script on scroll"
          style="box-shadow:0 6px 16px rgba(12,27,46,.25)"><span
            class="rig-num mono text-[.6875rem] font-semibold text-[#4479F5]" data-dynamic="true" data-kid="2-12-1-1"
            data-name="car rig section number"
            data-reason="text replaced by scroll script on each section change">01</span><span
            class="rig-name text-[.8125rem] font-semibold" data-dynamic="true" data-kid="2-12-1-2"
            data-name="car rig section name"
            data-reason="text replaced by scroll script on each section change">Overview</span></div>
        <div class="dir" data-dynamic="true" data-kid="2-12-2" data-name="car direction wrapper"
          data-reason="container rotation transform driven by scroll">
          <div class="turn" data-dynamic="true" data-kid="2-12-2-1" data-name="car rotation container"
            data-reason="transform rotate driven by scroll script">
            <span class="beam" data-kid="2-12-2-1-1" data-name="car left headlight beam" style="left:4px"></span><span
              class="beam" data-kid="2-12-2-1-2" data-name="car right headlight beam" style="left:60px"></span>
            <img alt="" class="car" data-kid="2-12-2-1-3" data-name="car 3D illustration" decoding="async"
              loading="lazy"  :src="'/images/mmcm/car-3d.png'" />
            <span class="hl" data-kid="2-12-2-1-4" data-name="car left headlight hotspot" style="left:20px"></span><span
              class="hl" data-kid="2-12-2-1-5" data-name="car right headlight hotspot" style="left:74px"></span>
            <span class="ind" data-kid="2-12-2-1-6" data-name="car left indicator light"
              style="left:16px;top:112px"></span><span class="ind" data-kid="2-12-2-1-7"
              data-name="car right indicator light" style="left:86px;top:112px"></span><span class="ind"
              data-kid="2-12-2-1-8" data-name="car left brake light" style="left:28px;top:18px"></span><span class="ind"
              data-kid="2-12-2-1-9" data-name="car right brake light" style="left:74px;top:18px"></span>
            <span class="tl" data-kid="2-12-2-1-10" data-name="car left tail light" style="left:26px"></span><span
              class="tl" data-kid="2-12-2-1-11" data-name="car right tail light" style="left:70px"></span>
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    
    
  </div>
</template>
