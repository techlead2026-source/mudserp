<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Full Page to Local Storage</title>
</head>
<body>
  
    <button onclick="savePageToLocalStorage()">Save Page</button>
    <button onclick="loadPageFromLocalStorage()">Load Page</button>

    <script>
        function savePageToLocalStorage() {
            // Get the entire HTML content of the body element
            const pageContent = document.body.innerHTML;

            // Save the HTML content to local storage
            localStorage.setItem('fullPageContent', pageContent);
            alert('Page content saved to local storage!');
        }

        function loadPageFromLocalStorage() {
            // Retrieve the HTML content from local storage
            const savedContent = localStorage.getItem('fullPageContent');

            // Replace the current body content with the saved content
            if (savedContent) {
                document.body.innerHTML = savedContent;
            } else {
                alert('No saved page content found in local storage.');
            }
        }
    </script>
</body>
</html>
