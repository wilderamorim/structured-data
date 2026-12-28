import { h } from 'vue'
import DefaultTheme from 'vitepress/theme'
import HeroExample from './HeroExample.vue'
import './custom.css'

export default {
  extends: DefaultTheme,
  Layout: () => h(DefaultTheme.Layout, null, { 'home-hero-image': () => h(HeroExample) }),
}
