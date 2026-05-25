<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel Użytkownika - Rezerwacja</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .time-slot {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            background-color: #e0e0e0;
            border: 1px solid #ccc;
            cursor: pointer;
            border-radius: 4px;
        }
        .time-slot:hover { background-color: #d0d0d0; }
        .selected { background-color: #4CAF50 !important; color: white; }
    </style>
</head>
<body>
    <h2>Witaj, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
    <a href="logout.php" style="color: red; float: right;">Wyloguj się</a>
    
    <hr>
    
    <h3>Zarezerwuj wizytę</h3>
    <form id="bookingForm">
        <input type="hidden" id="service_id" value="1">
        
        <label for="booking_date">Wybierz datę:</label>
        <input type="date" id="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
        
        <div id="hoursContainer" style="margin-top: 20px;">
            </div>

        <input type="hidden" id="selected_time" value="">
        <br><br>
        <button type="submit" id="submitBooking" style="display:none; padding: 10px 20px;">Potwierdź rezerwację</button>
    </form>

    <script>
    $(document).ready(function() {
        $('#booking_date').on('change', function() {
            var chosenDate = $(this).val();
            var serviceId = $('#service_id').val();
            
            if(chosenDate) {
                $('#hoursContainer').html('<p>Sprawdzanie dostępności...</p>');
                $('#submitBooking').hide();
                $('#selected_time').val('');

                $.ajax({
                    url: '../api/get-available-hours.php',
                    method: 'POST',
                    data: { date: chosenDate, service_id: serviceId },
                    dataType: 'json',
                    success: function(response) {
                        $('#hoursContainer').empty();
                        
                        if(response.success && response.hours.length > 0) {
                            $('#hoursContainer').append('<p>Wybierz godzinę:</p>');
                            $.each(response.hours, function(index, hour) {
                                $('#hoursContainer').append('<div class="time-slot" data-time="'+hour+'">'+hour+'</div>');
                            });
                        } else {
                            $('#hoursContainer').html('<p style="color: red;">Brak wolnych terminów w tym dniu.</p>');
                        }
                    },
                    error: function() {
                        $('#hoursContainer').html('<p style="color: red;">Wystąpił błąd po stronie serwera.</p>');
                    }
                });
            }
        });

        $(document).on('click', '.time-slot', function() {
            $('.time-slot').removeClass('selected');
            $(this).addClass('selected');
            $('#selected_time').val($(this).data('time'));
            $('#submitBooking').show();
        });

        $('#bookingForm').on('submit', function(e) {
            e.preventDefault(); 
            
            var chosenDate = $('#booking_date').val();
            var chosenTime = $('#selected_time').val();
            var serviceId = $('#service_id').val();

            if(!chosenTime) {
                alert('Proszę najpierw wybrać godzinę!');
                return;
            }

            $.ajax({
                url: '../api/book-visit.php',
                method: 'POST',
                data: { 
                    date: chosenDate, 
                    time: chosenTime, 
                    service_id: serviceId 
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        alert('Sukces! Wizyta została zarezerwowana.');
                        $('#booking_date').trigger('change'); 
                    } else {
                        alert('Błąd: ' + response.message);
                    }
                },
                error: function() {
                    alert('Wystąpił krytyczny błąd podczas rezerwacji.');
                }
            });
        });
    });
    </script>
</body>
</html>