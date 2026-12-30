// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({ url: 'api/holidays.php', data: { country: $('#country').val(), year: $('#year').val() }, dataType: 'json' })
    .done(function (data) {
      const list = $('<ul class="list-group list-group-flush">');
      data.holidays.forEach(function (h) {
        const where = h.regions.length ? ' · only ' + h.regions.join(', ') : '';
        list.append($('<li class="list-group-item px-0">').append(
          $('<div class="fw-semibold">').text(h.localName),
          $('<div class="small text-muted">').text(h.day + ', ' + h.date + ' · ' + h.name + where)
        ));
      });
      $('#result').empty().append(
        $('<h2 class="h5">').text(data.country + ' ' + data.year + ': ' + data.count + ' holidays'),
        list
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showHolidays);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
