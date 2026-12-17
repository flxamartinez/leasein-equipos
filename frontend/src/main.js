import { createApp } from 'vue'
import PrimeVue from 'primevue/config'
import { definePreset } from '@primeuix/themes'
import Aura from '@primeuix/themes/aura'
import App from './App.vue'
import './style.css'

const TemaBD2 = definePreset(Aura, {
  semantic: {
    primary: {
      50: '#f4f9fc',
      100: '#ddecf5',
      200: '#bad9ec',
      300: '#8dbfdf',
      400: '#539fcf',
      500: '#1a7fbf',
      600: '#14688f',
      700: '#11537c',
      800: '#0d405f',
      900: '#092d43',
      950: '#051926',
    },
  },
  components: {
    datatable: {
      headerCell: {
        background: 'var(--gridhead)',
        color: 'var(--text)',
        borderColor: 'var(--border-light)',
        padding: '3px 8px',
        hoverBackground: 'var(--sel)',
        hoverColor: 'var(--text)',
        selectedBackground: 'var(--gridhead)',
        selectedColor: 'var(--accent-dark)',
      },
      sortIcon: {
        color: 'var(--muted)',
        hoverColor: 'var(--text)',
        size: '11px',
      },
      bodyCell: {
        borderColor: 'var(--border-light)',
        padding: '2px 8px',
      },
      row: {
        color: 'var(--text)',
        hoverColor: 'var(--text)',
        hoverBackground: 'var(--toolbar)',
      },
      colorScheme: {
        light: {
          root: { borderColor: 'var(--border-light)' },
        },
      },
    },
  },
})

createApp(App)
  .use(PrimeVue, {
    theme: {
      preset: TemaBD2,
      options: {
        darkModeSelector: false,
        cssLayer: true,
      },
    },
  })
  .mount('#app')