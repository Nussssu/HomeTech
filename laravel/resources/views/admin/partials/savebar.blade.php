{{--
  Save bar fixed to the bottom of the screen.
  @param string $label   button text
  @param string $note    text on the left (default below)
  @param bool   $all     true = saves several forms on the page (button outside a form, handled by admin.js)
--}}
<div class="savebar">
  <span class="savebar__state" data-save-state data-clean="{{ $note ?? 'Changes update the live website immediately.' }}"><i></i><span>{{ $note ?? 'Changes update the live website immediately.' }}</span></span>
  @if (! empty($all))
    <div style="display: flex; align-items: center; gap: 10px">
      {{-- Shown by admin.js once something changed: undoes unsaved edits, or else the last saved change --}}
      <button type="button" class="btn btn--outline" data-undo-btn style="display: none" title="Undo (Ctrl+Z)">Undo</button>
      <button type="button" class="btn btn--primary" data-save-all>{{ $label }}</button>
    </div>
  @else
    <button type="submit" class="btn btn--primary">{{ $label }}</button>
  @endif
</div>
