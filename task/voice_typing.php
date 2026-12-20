<!DOCTYPE html>
<html>
<head>
    <title></title>
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <span id="start-recording"><i class="fa fa-microphone"></i></span>
    <script>
        // Check if the browser supports the Web Speech API
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new SpeechRecognition();            
        // Configure the Speech Recognition       
        recognition.lang = 'en-US';  // Set the language
        recognition.interimResults = false;  // Process only final results            
        recognition.maxAlternatives = 1;  // Number of possible alternatives for recognition

        // Start recognition on button click
        document.getElementById('start-recording').addEventListener('click', () => {
            recognition.start();
                        
        });
        // Handle the result     
        recognition.addEventListener('result', (event) => {
            const transcript = event.results[0][0].transcript;  // Get the recognized text
            document.getElementById('output').value  = transcript;  // Display the text
            // document.getElementById('editor112').textContent = transcript;  // Display the text
            console.log('Confidence: ' + event.results[0][0].confidence);  // Confidence score (optional)
        });
        // Handle errors
        recognition.addEventListener('error', (event) => {
            console.error('Speech recognition error:', event.error);
        });
        // Stop recognition after result is provided
        recognition.addEventListener('end', () => {
            console.log('Speech recognition has ended.');
        });
    </script>
</body>
</html>
