{{--
  Save bar fixed to the bottom of the screen.
  @param string $label   button text
  @param string $note    text on the left (default below)
  @param bool   $all     true = saves several forms on the page (button outside a form, handled by admin.js)
--}}
<div class="savebar">
  <span class="savebar__state" data-save-state data-clean="{{ $note ?? 'Changes update the live website immediately.' }}"><i></i><span>{{ $note ?? 'Changes update the live website immediately.' }}</span></span>
  @if (! empty($all))
    <button type="button" class="btn btn--primary" data-save-all>{{ $label }}</button>
  @else
    <button type="submit" class="btn btn--primary">{{ $label }}</button>
  @endif
</div>
