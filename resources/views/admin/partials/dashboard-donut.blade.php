@if (count($categories))
  <div class="donut-wrap">
    <svg id="donutSvg" viewBox="0 0 190 190" role="img" aria-label="Sales by category"></svg>
    <div class="donut-center">
      <b>{{ money($categoryTotal) }}</b>
      <span>{{ $periodLabel }}</span>
    </div>
  </div>
  <div class="donut-legend" id="donutLegend"></div>
@else
  <p class="dash-empty">No sales in this period yet.</p>
@endif
