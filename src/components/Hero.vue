
<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from "vue";
import maPhoto from "../assets/photo_ezechiel.jpeg";
import christmasCorner from "../assets/christmas/christmas.PNG";

// États du loader
const isVisible = ref(false);
const isAppLoading = ref(true);
const currentText = ref("Welcome !");

// Décorations actives jusqu'au 25 janvier 2027 inclus
const festiveEnd = new Date(2027, 0, 26, 0, 0, 0);
const isFestivePeriod = ref(new Date() < festiveEnd);

// Gestion du scroll
const previousBodyOverflow = ref("");

watch(
  isAppLoading,
  (loading) => {
    if (loading) {
      previousBodyOverflow.value = document.body.style.overflow;
      document.body.style.overflow = "hidden";
    } else {
      document.body.style.overflow = previousBodyOverflow.value;
    }
  },
  { immediate: true }
);

// Timers
let welcomeTimer;
let loadingTimer;
let revealTimer;

onMounted(() => {
  welcomeTimer = setTimeout(() => {
    currentText.value = "Bienvenue !";
  }, 1800);

  loadingTimer = setTimeout(() => {
    isAppLoading.value = false;

    revealTimer = setTimeout(() => {
      isVisible.value = true;
    }, 400);
  }, 3800);
});

onBeforeUnmount(() => {
  clearTimeout(welcomeTimer);
  clearTimeout(loadingTimer);
  clearTimeout(revealTimer);
  document.body.style.overflow = previousBodyOverflow.value;
});
</script>

<template>
  <div class="relative w-full min-h-screen">

    <!-- LOADER -->
    <Transition name="fade-overlay">
      <div
        v-if="isAppLoading"
        class="season-loader fixed inset-0 z-[9999]
               flex flex-col justify-between items-center
               py-20 px-4 overflow-hidden touch-none"
      >

        <!-- DÉCORATIONS PHOTOGRAPHIQUES AUX QUATRE COINS -->
        <div
          v-if="isFestivePeriod"
          class="season-decorations"
          aria-hidden="true"
        >

          <!-- Haut gauche -->
          <img
            :src="christmasCorner"
            alt=""
            draggable="false"
            class="season-corner season-corner--top-left"
          />

          <!-- Haut droite -->
          <img
            :src="christmasCorner"
            alt=""
            draggable="false"
            class="season-corner season-corner--top-right"
          />

          <!-- Bas gauche -->
          <img
            :src="christmasCorner"
            alt=""
            draggable="false"
            class="season-corner season-corner--bottom-left"
          />

          <!-- Bas droite -->
          <img
            :src="christmasCorner"
            alt=""
            draggable="false"
            class="season-corner season-corner--bottom-right"
          />

        </div>

        <!-- MESSAGE DE BIENVENUE -->
        <div
          class="loader-content mt-20 h-10
                 flex items-center justify-center
                 pointer-events-none"
        >
          <Transition name="slide-up" mode="out-in">
            <span
              :key="currentText"
              class="text-white text-3xl md:text-base
                     font-bold tracking-normal capitalize"
            >
              {{ currentText }}
            </span>
          </Transition>
        </div>

        <!-- ICÔNE DE CHARGEMENT -->
        <div
          class="loader-content flex items-center justify-center
                 h-[72px] w-20 bg-white rounded-xl
                 overflow-hidden relative shadow-lg"
        >
          <i
            class="ph ph-arrows-clockwise text-black
                   text-5xl md:text-6xl animate-sync-spin"
          ></i>
        </div>

        <!-- SIGNATURE -->
        <div
          class="loader-content flex flex-col items-center gap-2"
        >
          <h2
            class="text-white text-2xl font-light
                   tracking-normal lowercase"
          >
            Ezechiel
            <span class="font-black text-white">
              Kouakou
            </span>
          </h2>

          <div class="h-[1px] w-7 bg-white/80"></div>
        </div>

      </div>
    </Transition>

    <!-- PAGE D'ACCUEIL -->
    <section
      class="bg-white dark:bg-[#050505] min-h-screen w-full
             relative flex items-center justify-center
             overflow-hidden px-6 py-20 md:py-0
             transition-colors duration-500"
    >
      <div
        class="z-10 max-w-7xl w-full flex flex-col
               md:flex-row items-center gap-10 md:gap-16"
      >

        <!-- PORTRAIT -->
        <div
          class="flex-1 flex justify-center md:justify-start
                 transition-all duration-1000
                 ease-[cubic-bezier(0.23,1,0.32,1)]"
          :class="isVisible
            ? 'translate-x-0 opacity-100'
            : 'md:-translate-x-24 -translate-y-12 opacity-0'"
        >
          <div class="relative group">

            <div
              class="relative z-10 w-56 h-56
                     md:w-96 md:h-96 overflow-hidden rounded-xl"
            >
              <img
                :src="maPhoto"
                alt="Ezechiel"
                class="w-full h-full object-cover object-top
                       grayscale transition-all duration-500
                       group-hover:grayscale-0
                       group-hover:scale-105"
              />
            </div>

            <div
              class="absolute -top-3 -left-3
                     md:-top-4 md:-left-4
                     bg-zinc-900 dark:bg-white
                     text-white dark:text-black
                     px-3 py-1 md:px-4 md:py-2
                     font-bold uppercase text-[10px]
                     md:text-xs tracking-widest
                     skew-x-[-12deg] z-20 shadow-lg
                     transition-colors"
            >
              Étudiant
            </div>

          </div>
        </div>

        <!-- PRÉSENTATION -->
        <div
          class="flex-1 text-center md:text-left
                 transition-all duration-1000
                 ease-[cubic-bezier(0.23,1,0.32,1)] delay-150"
          :class="isVisible
            ? 'translate-x-0 opacity-100'
            : 'md:translate-x-24 translate-y-12 opacity-0'"
        >

          <h1
            class="text-zinc-900 dark:text-white
                   text-5xl md:text-8xl font-black
                   tracking-tighter mb-4 leading-none
                   font-display transition-colors"
          >
            Ezechiel
          </h1>

          <div
            class="h-1 w-16 md:w-20 bg-zinc-900
                   dark:bg-white mb-6 md:mb-8
                   mx-auto md:mx-0 transition-colors"
          ></div>

          <p
            class="text-zinc-600 dark:text-white/80
                   text-base md:text-2xl capitalize
                   tracking-[0.1em] md:tracking-[0.2em]
                   font-light leading-relaxed transition-colors"
          >
            Étudiant en 2è année de BTS SIO - Option SISR<br />

            <span class="font-bold text-zinc-900 dark:text-white">
              Systèmes, Réseaux & Cybersécurité.
            </span>
          </p>

          <!-- RÉSEAUX SOCIAUX -->
          <div
            class="mt-6 md:mt-8 flex justify-center
                   md:justify-start gap-6"
          >
            <a
              href="https://www.linkedin.com/in/ezechielk"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="LinkedIn"
              class="text-zinc-400 dark:text-white/30
                     hover:text-blue-500 transition-all duration-300"
            >
              <i class="ph ph-linkedin-logo text-[36px]"></i>
            </a>

            <a
              href="https://github.com/Ezechiel-kouakou"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="GitHub"
              class="text-zinc-400 dark:text-white/30
                     hover:text-zinc-900 dark:hover:text-white
                     transition-all duration-300"
            >
              <i class="ph ph-github-logo text-[36px]"></i>
            </a>
          </div>

          <!-- BOUTONS -->
          <div
            class="mt-8 md:mt-10 flex flex-wrap
                   justify-around md:justify-start gap-4
                   transition-all duration-300"
          >
            <slot name="actions"></slot>

            <router-link
              to="/tableau-synthese"
              class="flex items-center gap-2
                     text-xs md:text-sm font-bold
                     text-[#060b24] bg-white border
                     border-gray-200 px-5 py-2.5
                     rounded-lg hover:border-[#060b24]
                     hover:shadow-lg hover:-translate-y-0.5
                     transition-all duration-300 shadow-sm"
            >
              <i class="ph ph-layout text-lg"></i>
              <span>Tableau de synthèse</span>
            </router-link>

          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>

/* =========================================
   LOADER : FOND NOIR
========================================= */

.season-loader {
  position: fixed;
  background: #101010;
}

/* =========================================
   DÉCORATIONS DE NOËL
========================================= */

.season-decorations {
  position: absolute;
  inset: 0;
  overflow: hidden;
  pointer-events: none;
  z-index: 1;
}

.season-corner {
  position: absolute;
  display: block;

  width: clamp(150px, 27vw, 380px);
  height: auto;

  object-fit: contain;
  pointer-events: none;
  user-select: none;

  opacity: 0.97;
  filter: drop-shadow(0 3px 8px rgba(0, 0, 0, 0.25));
}

/* HAUT GAUCHE */
.season-corner--top-left {
  top: -8px;
  left: -8px;
}

/* HAUT DROITE */
.season-corner--top-right {
  top: -8px;
  right: -8px;
  transform: scaleX(-1);
}

/* BAS GAUCHE */
.season-corner--bottom-left {
  bottom: -8px;
  left: -8px;
  transform: scaleY(-1);
}

/* BAS DROITE */
.season-corner--bottom-right {
  bottom: -8px;
  right: -8px;
  transform: scale(-1, -1);
}

/* Le contenu central passe devant les images */
.loader-content {
  position: relative;
  z-index: 10;
}

/* =========================================
   ICÔNE DE CHARGEMENT
========================================= */

.animate-sync-spin {
  display: inline-block;
  animation: sync-spin 1.2s linear infinite !important;
}

@keyframes sync-spin {
  from {
    transform: rotate(0deg);
  }

  to {
    transform: rotate(360deg);
  }
}

/* =========================================
   TRANSITION DU TEXTE
========================================= */

.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.5s ease;
}

.slide-up-enter-from {
  opacity: 0;
  transform: translateY(5px);
}

.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-5px);
}

/* =========================================
   TRANSITION DU LOADER
========================================= */

.fade-overlay-leave-active {
  transition: opacity 0.8s ease;
}

.fade-overlay-leave-to {
  opacity: 0;
}

/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media (max-width: 640px) {

  .season-corner {
    width: clamp(125px, 39vw, 205px);
    opacity: 0.93;
  }

  .season-corner--top-left,
  .season-corner--top-right {
    top: 0;
  }

  .season-corner--bottom-left,
  .season-corner--bottom-right {
    bottom: 0;
  }
}

/* =========================================
   ACCESSIBILITÉ
========================================= */

@media (prefers-reduced-motion: reduce) {
  .animate-sync-spin {
    animation: none !important;
  }
}

/* =========================================
   PHOSPHOR ICONS
========================================= */

@import url("https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css");

@import url("https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css");

</style>
