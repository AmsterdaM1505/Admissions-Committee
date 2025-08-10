<script type="text/javascript">
        const sessionTimeout = 10 * 20 * 1000; // 10 секунд
        let timeLeft = sessionTimeout;
        let help = 0;
        function showSessionWarning() {
            Swal.fire({
                icon: 'warning',
                title: 'Внимание!',
                text: 'Ваша сессия скоро завершится. Сохраните данные.',})
        }
        function updateTimer() {
            timeLeft -= 1000;
        
            if (timeLeft <= 5 * 1000 && help === 0) {
                showSessionWarning();
                help = 1;
            }
        
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                window.location.href = "parts/logout.php";
            }
        }
        const timerInterval = setInterval(updateTimer, 1000);
        // Добавляем обработчики событий
        document.addEventListener('mousemove', resetSessionTimer);
        document.addEventListener('keypress', resetSessionTimer);
        function resetSessionTimer() {
            timeLeft = sessionTimeout;
            help = 0;
        }
    </script>