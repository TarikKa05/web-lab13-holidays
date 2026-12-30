// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showError(message) {
  $('#result').empty().append($('<p class="text-danger mb-0">').text(message));
}

function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({ url: 'api/holidays.php', data: { country: $('#country').val(), year: $('#year').val() }, dataType: 'json' })
    .done(function (data) {
      const list = $('<ul class="list-group list-group-flush">');
      data.holidays.forEach(function (h) {
        list.append($('<li class="list-group-item">').append(
          $('<strong>').text(h.localName),
          $('<div class="small text-muted">').text(h.date + ' · ' + h.day + ' · ' + h.name)
        ));
      });
      $('#result').empty().append(
        $('<h2 class="h5">').text(data.country + ' ' + data.year + ' (' + data.count + ')'),
        list
      );
    })
    .fail(function (xhr) {
      showError(xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.');
    });
}

$(function () {
  $('#load').on('click', showHolidays);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
