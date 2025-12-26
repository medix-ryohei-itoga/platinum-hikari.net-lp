import { intersectionObserver } from "./intersection-observer";

export function topAnimation() {
  class TopAnimatoin {
    topPage: HTMLElement;
    body: HTMLBodyElement;

    constructor() {
      this.body = document.querySelector('body');
      this.topPage = document.querySelector('.p-index');
      this.init();
    }

    init() {
      if(!this.topPage) return;
      this.sessionCheck();
      this.topBgVideoScroll();
    }

    sessionCheck() {
      const session = sessionStorage.getItem('topAnimation');
      if (session === 'true') {
        this.topAnimationShort();
      } else {
        this.topAnimation();
        sessionStorage.setItem('topAnimation', 'true');
      }
    }

    topAnimation() {
      this.body.classList.add('is-fixed');

      // videoが再生可能になったら再生する
      const video = document.querySelector('.p-bg_video') as HTMLVideoElement;
      if (video) {
        video.load();
        video.addEventListener('canplay', () => {
          video.play();

          setTimeout(() => {
            this.body.classList.add('is-fast');
          }, 500);

          setTimeout(() => {
            this.body.classList.add('is-animate');
          }, 4300);

          setTimeout(() => {
            this.body.classList.add('is-animate-vanish');
          }, 6000);

          setTimeout(() => {
            this.body.classList.add('is-loaded');
          }, 6800);

          setTimeout(() => {
            this.body.classList.add('is-finish');
            this.body.classList.remove('is-fixed');
          }, 7000);
        });
      }
    }

    topAnimationShort() {
      const video = document.querySelector('.p-bg_video') as HTMLVideoElement;
      if (video) {
        video.load();
        video.play();
        this.body.classList.add('is-visited');

        setTimeout(() => {
          this.body.classList.add('is-loaded');
          this.body.classList.add('is-finish');
          this.body.classList.remove('is-fixed');
        }, 100);
      }
    }

    topBgVideoScroll() {
      intersectionObserver(
        {
          root: null,
          rootMargin: '0px',
          threshold: 0,
        },
        {
          type: 'inBottom',
          observationTarget: '.p-top-product',
          changeTarget: '.p-bg',
          addClass: null,
          changeTargetAddClass: 'is-through',
          bodyAddClass: false,
        }
      )
    }
  }

  new TopAnimatoin();
}