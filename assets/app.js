$(function () {
  $('[data-modal]').on('click', function () { $('#' + $(this).data('modal')).addClass('open'); });
  $('.modal-close, .modal').on('click', function (e) { if (e.target === this) $('.modal').removeClass('open'); });
  $('.modal-card').on('click', function (e) { e.stopPropagation(); });
  $('.delete-form').on('submit', function () { return confirm('Delete this student record?'); });
  $('.edit-student').on('click', function () {
    const s = $(this).data('student'), $form = $('#student-modal form');
    Object.keys(s).forEach(key => $form.find('[name="' + key + '"]').val(s[key]));
    $('#student-title').text('Edit student record'); $('#student-modal').addClass('open');
  });
  setTimeout(() => $('.alert').fadeOut(), 3500);
});

