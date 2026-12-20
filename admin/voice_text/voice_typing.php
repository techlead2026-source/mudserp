
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speech to Text Converter</title>
</head>
<body>


   <script>
    // Create a new SpeechRecognition instance
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = new SpeechRecognition();

    // Configure recognition settings
    recognition.lang = 'en-US';  // Set language
    recognition.interimResults = false;  // Do not return interim results
    recognition.maxAlternatives = 1;  // Return only the best match

    // Function to start speech recognition for a specific input
    function startSpeechRecognition(inputId) {
        recognition.start();  // Start the speech recognition

        recognition.onresult = function(event) {
            var spokenText = event.results[0][0].transcript;  
            console.log('You said:', spokenText);

            let inputEl = document.getElementById(inputId);
            
            // Pehle se likhe hue content ke aage naya text add karna
            if (inputEl.value.trim() !== "") {
                inputEl.value += " " + spokenText;
            } else {
                inputEl.value = spokenText;
            }
        };

        recognition.onspeechend = function() {
            recognition.stop();  
        };

        recognition.onerror = function(event) {
            console.error('Error occurred in recognition:', event.error);
        };
    }
</script>


</body>
</html>
