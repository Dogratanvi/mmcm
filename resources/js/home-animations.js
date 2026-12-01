import Lenis from 'lenis'
import { gsap } from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(ScrollTrigger)

export function runHomePageScripts() {
    const root = document.querySelector('.v6')
    if (!root) return

    const lenis = new Lenis({ duration: 1.15 })
    lenis.on('scroll', ScrollTrigger.update)
    gsap.ticker.add((time) => lenis.raf(time * 1000))
    gsap.ticker.lagSmoothing(0)

    gsap.from('.v6 .hero-img', {
        scale: 1.1,
        duration: 2.2,
        ease: 'power2.out',
    })

    gsap.from('.v6 .hc', {
        y: 40,
        opacity: 0,
        duration: 1.1,
        ease: 'power3.out',
        stagger: 0.12,
        delay: 0.2,
    })

    root.querySelectorAll('.rise').forEach((element) => {
        gsap.from(element, {
            y: 50,
            opacity: 0,
            duration: 1.1,
            ease: 'power3.out',
            scrollTrigger: { trigger: element, start: 'top 85%' },
        })
    })

    root.querySelectorAll('.unmask').forEach((element) => {
        gsap.from(element, {
            clipPath: 'inset(0 0 100% 0 round 16px)',
            duration: 1.4,
            ease: 'power4.out',
            scrollTrigger: { trigger: element, start: 'top 85%' },
        })
    })

    root.querySelectorAll('.cards-in').forEach((element) => {
        gsap.from(element, {
            y: 50,
            opacity: 0,
            duration: 1.1,
            ease: 'power3.out',
            scrollTrigger: { trigger: element, start: 'top 85%' },
        })
    })

    const resilienceImage = root.querySelector('.r-img')
    if (resilienceImage) {
        gsap.fromTo(resilienceImage, { scale: 1.2 }, {
            scale: 1.16,
            ease: 'none',
            scrollTrigger: {
                trigger: resilienceImage.parentElement,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        })
    }

    const wind = root.querySelector('.wind')
    if (wind) {
        gsap.from(root.querySelectorAll('.wstop'), {
            y: 24,
            opacity: 0,
            duration: 0.8,
            ease: 'power3.out',
            stagger: 0.15,
            scrollTrigger: { trigger: wind, start: 'top 85%' },
        })
    }

    const steps = root.querySelector('.steps')
    if (steps) {
        gsap.from(root.querySelectorAll('.steps .step'), {
            y: 60,
            opacity: 0,
            duration: 1,
            ease: 'power3.out',
            stagger: 0.12,
            scrollTrigger: { trigger: steps, start: 'top 85%' },
        })

        gsap.from('.v6 .v-fill', {
            scaleX: 0,
            transformOrigin: 'left center',
            duration: 1.8,
            ease: 'power2.inOut',
            scrollTrigger: { trigger: steps, start: 'top 85%' },
        })
    }

    const setupRoadCar = () => {
        if (innerWidth < 1440) return

        const sections = [...root.querySelectorAll(':scope > section')]
        const windSection = root.querySelector('.wind')
        const glass = root.querySelector('.groad')
        const svg = root.querySelector('.gsvg')
        const pathElement = svg?.querySelector('#v6-path')
        const rig = root.querySelector('.v6-rig')
        if (!windSection || !glass || !svg || !pathElement || !rig) return

        const paths = [...svg.querySelectorAll('.rp')]
        const ringRect = svg.querySelector('.ringrect')
        const num = rig.querySelector('.rig-num')
        const name = rig.querySelector('.rig-name')
        const direction = rig.querySelector('.dir')
        const names = ['Overview', 'Infrastructure', 'What We Build', 'Capabilities', 'Ecosystem', 'Why MMCM', 'Value', 'Resilience', 'Get in Touch']

        const relativeTop = (element) => element.getBoundingClientRect().top - root.getBoundingClientRect().top

        const width = root.offsetWidth
        const height = root.offsetHeight
        const windTop = relativeTop(windSection)
        const left = 64
        const right = width - 64
        const scale = width / 1440
        const x = (value) => +(value * scale).toFixed(1)
        const bottom = windTop + 500
        const top = windTop + 190
        const end = height + 44

        const route = `L${left} ${bottom - 90} C${left} ${bottom - 40} ${x(100)} ${bottom} ${x(150)} ${bottom} H${x(340)} C${x(395)} ${bottom} ${x(420)} ${bottom - 25} ${x(420)} ${bottom - 80} V${top + 80} C${x(420)} ${top + 35} ${x(445)} ${top} ${x(490)} ${top} H${x(530)} C${x(575)} ${top} ${x(600)} ${top + 35} ${x(600)} ${top + 80} V${bottom - 80} C${x(600)} ${bottom - 35} ${x(625)} ${bottom} ${x(670)} ${bottom} H${x(770)} C${x(820)} ${bottom} ${x(845)} ${bottom - 35} ${x(845)} ${bottom - 80} V${top + 80} C${x(845)} ${top + 35} ${x(870)} ${top} ${x(915)} ${top} H${x(985)} C${x(1030)} ${top} ${x(1055)} ${top + 35} ${x(1055)} ${top + 80} V${bottom - 80} C${x(1055)} ${bottom - 35} ${x(1080)} ${bottom} ${x(1125)} ${bottom} H${right - 90} C${right - 40} ${bottom} ${right} ${bottom + 50} ${right} ${bottom + 90} L${right} ${end}`
        const pathData = `M${left} -44 L${left} ${windTop}` + route

        paths.forEach((path) => path.setAttribute('d', pathData))
        svg.setAttribute('width', width)
        svg.setAttribute('height', height)
        svg.setAttribute('viewBox', `0 0 ${width} ${height}`)
        ringRect?.setAttribute('width', width)
        ringRect?.setAttribute('height', height)

        const updateCar = () => {
            const totalLength = pathElement.getTotalLength()
            const y = scrollY + innerHeight * 0.55 - (root.getBoundingClientRect().top + scrollY)
            const progressLength = y < windTop
                ? Math.max(0, y + 44)
                : Math.min(totalLength, y - windTop + (windTop + 500))
            const length = Math.max(0, Math.min(totalLength, progressLength))
            const point = pathElement.getPointAtLength(length)
            const previous = pathElement.getPointAtLength(Math.max(0, length - 2))
            const next = pathElement.getPointAtLength(Math.min(totalLength, length + 2))
            const angle = Math.atan2(next.y - previous.y, next.x - previous.x) * 180 / Math.PI - 90

            rig.style.transform = `translate(${point.x - 58}px, ${point.y - 77}px)`
            direction.style.transform = `rotate(${angle}deg)`

            let sectionIndex = sections.findIndex((section) => {
                const topPosition = relativeTop(section)
                return point.y >= topPosition && point.y < topPosition + section.offsetHeight
            })
            if (sectionIndex < 0) sectionIndex = 0
            if (num) num.textContent = String(sectionIndex + 1).padStart(2, '0')
            if (name) name.textContent = names[sectionIndex] ?? 'Overview'
        }

        updateCar()
        const onScroll = () => requestAnimationFrame(updateCar)
        window.addEventListener('scroll', onScroll, { passive: true })
        window.addEventListener('resize', updateCar)
        return () => {
            window.removeEventListener('scroll', onScroll)
            window.removeEventListener('resize', updateCar)
        }
    }

    setupRoadCar()

    const orbitButton = root.querySelector('.orb-toggle')
    if (orbitButton) {
        orbitButton.addEventListener('click', () => {
            const orbit = root.querySelector('.orbit')
            if (!orbit) return
            orbit.classList.toggle('paused')
            const label = orbitButton.querySelector('span')
            if (label) label.textContent = orbit.classList.contains('paused') ? 'Resume' : 'Pause'
        })
    }

    return () => {
        lenis.destroy()
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill())
    }
}
