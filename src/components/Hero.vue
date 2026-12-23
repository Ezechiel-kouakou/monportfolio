
<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from "vue";
import maPhoto from "../assets/photo_ezechiel.jpeg";

// États du chargement et de la visibilité
const isVisible = ref(false);
const isAppLoading = ref(true);
const currentText = ref("Welcome !");

// Décorations actives jusqu'au 25 janvier 2027 inclus
const isFestivePeriod = ref(
  new Date() < new Date("2027-01-26T00:00:00")
);

// Gestion du scroll pendant le loader
watch(
  isAppLoading,
  (loading) => {
    document.body.style.overflow = loading ? "hidden" : "";
  },
  { immediate: true }
);

// Timers pour les animations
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
  document.body.style.overflow = "";
});
</script>

<template>
  <div class="relative w-full min-h-screen">

    <!-- LOADER -->
    <Transition name="fade-overlay">
      <div
        v-if="isAppLoading"
        class="season-loader fixed inset-0 z-[9999] flex flex-col
               justify-between items-center py-20 px-4
               overflow-hidden touch-none"
      >

        <!-- DÉCORATIONS DE NOËL AUX QUATRE COINS -->
        <div
          v-if="isFestivePeriod"
          class="season-decorations"
          aria-hidden="true"
        >

          <!-- Haut gauche / haut droite / bas gauche / bas droite -->
          <svg
            v-for="corner in ['top-left', 'top-right', 'bottom-left', 'bottom-right']"
            :key="corner"
            :class="['season-corner', `season-corner--${corner}`]"
            viewBox="0 0 420 250"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >

            <!-- Guirlande principale -->
            <path
              d="M-25 12 C65 20 75 76 145 101
                 C225 130 270 135 430 248"
              stroke="#1D3D2B"
              stroke-width="15"
              stroke-linecap="round"
            />

            <path
              d="M-25 12 C65 20 75 76 145 101
                 C225 130 270 135 430 248"
              stroke="#35583C"
              stroke-width="7"
              stroke-linecap="round"
            />

            <!-- Feuillage naturel -->
            <g
              stroke="#426C48"
              stroke-width="3"
              stroke-linecap="round"
            >
              <path d="M22 22 L3 2 M22 22 L12 -5 M22 22 L36 -4 M22 22 L48 8"/>
              <path d="M45 32 L22 13 M45 32 L31 4 M45 32 L58 5 M45 32 L73 18"/>
              <path d="M72 47 L45 25 M72 47 L57 18 M72 47 L85 19 M72 47 L102 34"/>
              <path d="M101 68 L78 45 M101 68 L91 37 M101 68 L117 39 M101 68 L132 55"/>
              <path d="M132 91 L109 68 M132 91 L123 61 M132 91 L150 66 M132 91 L164 78"/>
              <path d="M169 112 L145 90 M169 112 L161 83 M169 112 L188 88 M169 112 L203 102"/>
              <path d="M211 131 L190 109 M211 131 L205 103 M211 131 L232 110 M211 131 L245 123"/>
              <path d="M252 157 L230 135 M252 157 L246 128 M252 157 L270 135 M252 157 L285 150"/>
              <path d="M290 183 L269 161 M290 183 L284 154 M290 183 L311 164 M290 183 L324 180"/>
              <path d="M329 211 L309 188 M329 211 L324 181 M329 211 L348 192 M329 211 L363 207"/>
            </g>

            <g
              stroke="#254A32"
              stroke-width="3"
              stroke-linecap="round"
            >
              <path d="M54 38 L40 66 M54 38 L25 51 M54 38 L64 68"/>
              <path d="M112 76 L93 105 M112 76 L85 91 M112 76 L121 107"/>
              <path d="M188 122 L170 149 M188 122 L159 137 M188 122 L197 153"/>
              <path d="M267 166 L250 195 M267 166 L240 183 M267 166 L275 197"/>
            </g>

            <!-- Petites lumières dorées -->
            <g fill="#E9BD70">
              <circle cx="39" cy="27" r="4" class="season-light"/>
              <circle cx="92" cy="62" r="3.5" class="season-light"/>
              <circle cx="151" cy="105" r="4" class="season-light"/>
              <circle cx="221" cy="139" r="3.5" class="season-light"/>
              <circle cx="292" cy="187" r="4" class="season-light"/>
            </g>

            <!-- Boule rouge -->
            <g>
              <path d="M106 68 V85" stroke="#C9A96E" stroke-width="2"/>
              <path d="M100 84 H112 V90 H100 Z" fill="#C5A35D"/>
              <circle cx="106" cy="106" r="18" fill="#922D35"/>
              <circle cx="100" cy="100" r="5" fill="#EBA0A0" opacity=".6"/>
              <path d="M98 117 Q106 122 114 116" stroke="#C66A69" stroke-width="2" fill="none"/>
            </g>

            <!-- Cloche dorée -->
            <g>
              <path d="M235 125 V146" stroke="#C9A96E" stroke-width="2"/>
              <path
                d="M219 162 Q219 144 235 144
                   Q251 144 251 162 L257 170
                   H213 Z"
                fill="#C4A15E"
                stroke="#E8CC91"
                stroke-width="2"
              />
              <path d="M210 171 H260" stroke="#E8CC91" stroke-width="3" stroke-linecap="round"/>
              <circle cx="235" cy="174" r="4" fill="#A87936"/>
              <path d="M229 155 Q235 149 241 155" stroke="#F5D99A" stroke-width="2" fill="none"/>
            </g>

            <!-- Nœud rouge -->
            <g transform="translate(52 25)">
              <path
                d="M0 10 C-22 -8 -34 9 -14 23
                   L0 17 L14 23 C34 9 22 -8 0 10Z"
                fill="#96333B"
                stroke="#C86A68"
                stroke-width="2"
              />
              <path d="M0 11 L-12 37 L-2 32 L5 40 L5 15" fill="#96333B"/>
              <path d="M0 11 L18 37 L8 32 L2 40 L-5 15" fill="#A63B40"/>
              <circle cx="0" cy="12" r="6" fill="#D6AC73"/>
            </g>

            <!-- Quelques petites étoiles -->
            <g fill="#D5B273">
              <path d="M310 65 L314 76 L325 80 L314 84 L310 95 L306 84 L295 80 L306 76 Z"/>
              <path d="M365 165 L368 173 L376 176 L368 179 L365 187 L362 179 L354 176 L362 173 Z"/>
            </g>

          </svg>
        </div>

        <!-- CONTENU CENTRAL DU LOADER -->
        <div class="loader-content mt-20 h-10 flex items-center justify-center pointer-events-none">
          <Transition name="slide-up" mode="out-in">
            <span
              :key="currentText"
              class="text-white text-3xl md:text-base font-bold tracking-normal"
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
          <i class="ph ph-arrows-clockwise text-black text-5xl animate-sync-spin"></i>
        </div>

        <!-- SIGNATURE -->
        <div class="loader-content flex flex-col items-center gap-2">
          <h2 class="text-white text-2xl font-light tracking-normal lowercase">
            Ezechiel
            <span class="font-black text-white">Kouakou</span>
          </h2>
          <div class="h-[1px] w-7 bg-white/80"></div>
        </div>

      </div>
    </Transition>

    <!-- HERO PRINCIPAL : CONSERVÉ -->
    <section
      class="bg-white dark:bg-[#050505] min-h-screen w-full relative
             flex items-center justify-center overflow-hidden
             px-6 py-20 md:py-0 transition-colors duration-500"
    >
      <div class="z-10 max-w-7xl w-full flex flex-col md:flex-row items-center gap-10 md:gap-16">

        <!-- PORTRAIT -->
        <div
          class="flex-1 flex justify-center md:justify-start
                 transition-all duration-1000 ease-[cubic-bezier(0.23,1,0.32,1)]"
          :class="isVisible
            ? 'translate-x-0 opacity-100'
            : 'md:-translate-x-24 -translate-y-12 opacity-0'"
        >
          <div class="relative group">
            <div class="relative z-10 w-56 h-56 md:w-96 md:h-96
                        border-0 overflow-hidden rounded-xl">
              <img
                :src="maPhoto"
                alt="Ezechiel"
                class="w-full h-full object-cover object-top grayscale
                       transition-all duration-500
                       group-hover:grayscale-0 group-hover:scale-105"
              />
            </div>

            <div
              class="absolute -top-3 -left-3 md:-top-4 md:-left-4
                     bg-zinc-900 dark:bg-white text-white dark:text-black
                     px-3 py-1 md:px-4 md:py-2 font-bold uppercase
                     text-[10px] md:text-xs tracking-widest
                     skew-x-[-12deg] z-20 shadow-lg transition-colors"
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
            class="text-zinc-900 dark:text-white text-5xl md:text-8xl
                   font-black tracking-tighter mb-4 leading-none
                   font-display transition-colors"
          >
            Ezechiel
          </h1>

          <div
            class="h-1 w-16 md:w-20 bg-zinc-900 dark:bg-white
                   mb-6 md:mb-8 mx-auto md:mx-0 transition-colors"
          ></div>

          <p
            class="text-zinc-600 dark:text-white/80 text-base md:text-2xl
                   capitalize tracking-[0.1em] md:tracking-[0.2em]
                   font-light leading-relaxed transition-colors"
          >
            Étudiant en 2è année de BTS SIO - Option SISR<br />
            <span class="font-bold text-zinc-900 dark:text-white">
              Systèmes, Réseaux & Cybersécurité.
            </span>
          </p>

          <div class="mt-6 md:mt-8 flex justify-center md:justify-start gap-6">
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

          <div
            class="mt-8 md:mt-10 flex flex-wrap justify-around
                   md:justify-start gap-4 transition-all duration-300"
          >
            <slot name="actions"></slot>

            <router-link
              to="/tableau-synthese"
              class="flex items-center gap-2 text-xs md:text-sm font-bold
                     text-[#060b24] bg-white border border-gray-200
                     px-5 py-2.5 rounded-lg hover:border-[#060b24]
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
/* -------------------------------------------------
   LOADER : FOND NOIR SOBRE
------------------------------------------------- */

.season-loader {
  background: #101010;
}

/* Le contenu central reste au-dessus des décorations */
.loader-content {
  position: relative;
  z-index: 10;
}

/* -------------------------------------------------
   DÉCORATIONS AUX QUATRE COINS
------------------------------------------------- */

.season-decorations {
  position: absolute;
  inset: 0;
  pointer-events: none;
  overflow: hidden;
  z-index: 1;
}

.season-corner {
  position: absolute;
  width: clamp(190px, 29vw, 420px);
  height: auto;
  opacity: 0.96;
  pointer-events: none;
}

/* En haut */
.season-corner--top-left {
  top: -8px;
  left: -8px;
}

.season-corner--top-right {
  top: -8px;
  right: -8px;
  transform: scaleX(-1);
}

/* En bas */
.season-corner--bottom-left {
  bottom: -8px;
  left: -8px;
  transform: scaleY(-1);
}

.season-corner--bottom-right {
  bottom: -8px;
  right: -8px;
  transform: scale(-1, -1);
}

/* Petite variation lumineuse des ampoules */
.season-light {
  filter: drop-shadow(0 0 4px #E9BD70);
  animation: light-glow 2.8s ease-in-out infinite alternate;
}

.season-light:nth-child(even) {
  animation-delay: 1.2s;
}

@keyframes light-glow {
  from {
    opacity: 0.65;
  }
  to {
    opacity: 1;
  }
}

/* -------------------------------------------------
   ANIMATION DE CHARGEMENT
------------------------------------------------- */

.animate-sync-spin {
  display: inline-block;
  animation: sync-spin 1.2s linear infinite;
}

@keyframes sync-spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Transition du texte */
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

/* Disparition du loader */
.fade-overlay-leave-active {
  transition: opacity 0.8s ease;
}

.fade-overlay-leave-to {
  opacity: 0;
}

/* -------------------------------------------------
   RESPONSIVE
------------------------------------------------- */

@media (max-width: 640px) {
  .season-corner {
    width: clamp(145px, 43vw, 220px);
    opacity: 0.9;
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

/* Respect des préférences d'accessibilité */
@media (prefers-reduced-motion: reduce) {
  .season-light,
  .animate-sync-spin {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
  }
}

/* Import Phosphor */
@import url("https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css");
@import url("https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css");
</style>
