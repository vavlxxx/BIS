<div class="team-modal" id="teamModal" aria-hidden="true" role="dialog">
  <div class="team-modal__backdrop" data-team-close></div>
  <div class="team-modal__dialog" aria-modal="true" aria-labelledby="teamModalTitle">
    <button class="team-modal__close" type="button" aria-label="Закрыть" data-team-close>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
        <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <div class="team-modal__image">
      <img alt="" data-team-modal-image>
    </div>
    <div class="team-modal__body">
      <h3 class="team-modal__name" id="teamModalTitle" data-team-modal-name></h3>
      <p class="team-modal__role" data-team-modal-role></p>
      <p class="team-modal__since" data-team-modal-since></p>
      <div class="team-modal__text" data-team-modal-text></div>
      <div data-team-modal-education></div>
    </div>
  </div>
</div>
