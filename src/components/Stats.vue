<script setup>
import { ref, onMounted } from "vue";
import zeroTrustBadge from "../assets/zero-trust-security-essentials_bagde_for_port.png";
import az900Badge from "../assets/AZ900.png";

const isVisible = ref(false);
const sectionRef = ref(null);

// Remplace la liste des stacks par les certifications obtenues.
// Ajoute une entrée ici quand l'AZ-900 sera validée.
const certifications = [
  {
    name: "Microsoft Certified : Azure Fundamentals (AZ-900)",
    issuer: "Microsoft",
    year: "2026",
    badge: az900Badge,
    verifyUrl: "https://learn.microsoft.com/api/credentials/share/fr-fr/KouakouKOUAKOU-3162/4C01836D35612510?sharingId=F75F806BD34CA4CA",
    dir: "from-right",
    delay: "delay-300",
  },
    {
    name: "Zero Trust Security Essentials",
    issuer: "Cato Networks",
    year: "2026",
    badge: zeroTrustBadge,
    verifyUrl: "https://certifications.catonetworks.com/certificates/55ejn2qqy2",
    dir: "from-left",
    delay: "delay-100",
  },
];

onMounted(() => {
  const observer = new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting) {
        isVisible.value = true;
      }
    },
    { threshold: 0.3 },
  );

  if (sectionRef.value) observer.observe(sectionRef.value);
});
</script>

<template>
  <section
    id="certifications"
    class="bg-white dark:bg-black w-full py-12 md:py-20 overflow-hidden transition-colors duration-500"
  >
    <div class="max-w-7xl mx-auto px-6" ref="sectionRef">

      <div class="mb-8 md:mb-10">
        <span
          class="section-label text-zinc-400 dark:text-white/40 text-[10px] md:text-[12px] transition-colors duration-500"
        >
          Certifications
        </span>
        <div class="h-[1px] w-12 bg-zinc-900 dark:bg-white mt-3 transition-colors"></div>
      </div>

      <!-- flex-wrap au lieu d'une grille figée : chaque carte garde sa largeur -->
      <div class="flex flex-wrap gap-6 md:gap-5">
        <a
          v-for="cert in certifications"
          :key="cert.name"
          :href="cert.verifyUrl"
          target="_blank"
          rel="noopener noreferrer"
          class="group/card w-full md:w-auto md:max-w-sm"
        >
          <div
            class="transition-all duration-[1500ms] ease-[cubic-bezier(0.23,1,0.32,1)] flex flex-col sm:flex-row items-center sm:items-start gap-4 md:gap-5 w-full
                   p-6 md:p-7 bg-zinc-50 dark:bg-[#080808] dark:border-white/5
                   rounded-xl shadow-xl dark:shadow-[0_0_50px_rgba(0,0,0,0.5)]
                   group-hover/card:border-black dark:group-hover/card:border-emerald-500 border border-transparent"
            :class="[
              cert.delay,
              isVisible
                ? 'translate-x-0 translate-y-0 opacity-100'
                : 'opacity-0',
              !isVisible && cert.dir === 'from-left'
                ? 'md:-translate-x-40 -translate-y-10'
                : '',
              !isVisible && cert.dir === 'from-right'
                ? 'md:translate-x-40 -translate-y-10'
                : '',
              !isVisible && cert.dir === 'from-top'
                ? '-translate-y-20 md:-translate-y-40'
                : '',
              !isVisible && cert.dir === 'from-bottom'
                ? 'translate-y-20 md:translate-y-40'
                : '',
            ]"
          >
            <div
              class="flex-shrink-0 w-16 h-16 md:w-20 md:h-20 bg-white dark:bg-black rounded-2xl md:rounded-3xl flex items-center justify-center border border-zinc-200 dark:border-white/10 transition-all duration-500 shadow-sm dark:shadow-none overflow-hidden"
            >
              <img
                :src="cert.badge"
                :alt="cert.issuer + ' - ' + cert.name"
                class="w-10 h-10 md:w-12 md:h-12 object-contain group-hover/card:scale-110 transition-transform duration-300"
              />
            </div>

            <div class="text-center sm:text-left">
              <p class="stack-name text-[10px] md:text-[12px] text-zinc-400 dark:text-white/40 transition-colors duration-500 mb-1">
                {{ cert.issuer }}
              </p>
              <h3 class="text-zinc-900 dark:text-white text-sm md:text-base font-bold leading-snug transition-colors group-hover/card:underline">
                {{ cert.name }}
              </h3>
              <p class="text-zinc-500 dark:text-white/50 text-xs md:text-sm mt-1">
                Certification obtenue · {{ cert.year }}
              </p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.stack-name,
.section-label {
  display: block;
  font-weight: 200;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  font-family: "Segoe UI", sans-serif;
}

@media (min-width: 768px) {
  .stack-name,
  .section-label {
    letter-spacing: 0.3em;
  }
}

.delay-100 { transition-delay: 150ms; }
.delay-300 { transition-delay: 350ms; }
.delay-500 { transition-delay: 550ms; }
.delay-700 { transition-delay: 750ms; }
.delay-900 { transition-delay: 950ms; }
</style>