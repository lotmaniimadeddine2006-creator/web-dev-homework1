// Exercise 7 - AJAX use case: automatic saving of attendance
// Assumed table structure (adapt the selectors to your session page):
//   <table id="attendance-table" data-session-id="1">
//     <tr data-student-id="12">
//       <td>Last name</td><td>First name</td>
//       <td><input type="checkbox" class="present"></td>
//       <td><input type="checkbox" class="participated"></td>
//     </tr>
//   </table>
//   <p id="save-status"></p>

$(document).ready(function () {

    var $status = $('#save-status');

    function showStatus(text, color) {
        $status.text(text).css('color', color);
    }

    // Delegated event: also works for rows added later (Exercise 3)
    $('#attendance-table').on('change', '.present, .participated', function () {

        var $row = $(this).closest('tr');
        var present = $row.find('.present').is(':checked');
        var participated = $row.find('.participated').is(':checked');

        // Same rule as Exercise 1: one cannot participate without being present
        if (!present && participated) {
            $row.find('.participated').prop('checked', false);
            participated = false;
        }

        showStatus('Saving...', 'gray');

        $.ajax({
            url: 'save_attendance.php',
            method: 'POST',
            dataType: 'json',
            data: {
                session_id: $('#attendance-table').data('session-id'),
                student_id: $row.data('student-id'),
                present: present ? 1 : 0,
                participated: participated ? 1 : 0
            }
        })
        .done(function (response) {
            if (response.success) {
                showStatus('Saved at ' + new Date().toLocaleTimeString(), 'green');
            } else {
                showStatus('Error: ' + response.message, 'red');
            }
        })
        .fail(function () {
            showStatus('Server unreachable. The change was not saved.', 'red');
        });
    });
});