<?php
	$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
	include_once($config_link);

	if(isset($_POST['submit'])){
		$tkt_id= $_POST['tkt_id'];
		$feedback= $_POST['feedback'];
		$sql= "update support_tktdetails set customer_feedback='$feedback' where tkt_id='$tkt_id'";
		mysqli_query($db,$sql);
		echo "<script>alert('Thank You for your feedback'); window.location.href='thankyou.php';</script>";
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f4f4f4;
            padding: 20px;
        }

        .feedback-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 30px;
        }

        .ratings-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .rating {
            cursor: pointer;
            padding: 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #f9f9f9;
            flex: 1 1 30%;
            min-width: 100px;
        }

        .rating img {
            width: 50px;
            margin-bottom: 10px;
        }

        .rating small {
            display: block;
            font-size: 1rem;
            font-weight: 500;
            color: #555;
        }

        .rating:hover, .rating.active {
            background: #667eea;
            color: #fff;
            transform: translateY(-5px);
        }

        .rating:hover small, .rating.active small {
            color: #fff;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            resize: none;
        }

        .btn {
            background: #667eea;
            color: #fff;
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #764ba2;
        }

        @media (max-width: 768px) {
            .feedback-container {
                padding: 30px;
            }

            h2 {
                font-size: 1.5rem;
            }

            .ratings-container {
                flex-direction: row;
            }

            .rating {
                flex: 1 1 45%;
            }
        }

        @media (max-width: 480px) {
            .feedback-container {
                padding: 20px;
            }

            .rating {
                flex: 1 1 100%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <form action="feedback_form.php" method="post" class="feedback-container">
        <h2>How satisfied are you with our customer support service?</h2>
        <input type="hidden" name="tkt_id" value="<?php echo $_GET['tkt_id']?>">
        <div class="ratings-container">
            <div class="rating" data-feedback="Bad">
                <img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-17.png" alt="Bad">
                <small>Bad</small>
            </div>
            <div class="rating" data-feedback="Good">
                <img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-3.png" alt="Good">
                <small>Good</small>
            </div>
            <div class="rating" data-feedback="Excellent">
                <img src="https://img.icons8.com/external-neu-royyan-wijaya/64/000000/external-emoji-neumojis-smiley-neu-royyan-wijaya-30.png" alt="Excellent">
                <small>Excellent</small>
            </div>
			
			<select id="feedback-template" style="display:none; width:100%; padding:15px; margin-bottom:0px; border-radius:8px; border:1px solid #ddd;">
    <option value="">Select a reason</option>
</select>

        </div>
        <textarea id="feedback-textarea" name="feedback" placeholder="Tell us more about your experience..."></textarea>
        <button type="submit" class="btn" name="submit">Submit Feedback</button>
    </form>


	
	<script>
    const ratings = document.querySelectorAll('.rating');
    const feedbackTextarea = document.getElementById('feedback-textarea');
    const templateSelect = document.getElementById('feedback-template');

    const templates = {
    Bad: [
        { label: "Delay in On Boarding", value: "Delay in On Boarding / Implementation" },
        { label: "Communication issue", value: "Communication issue" },
        { label: "Support issue", value: "Support issue" }
    ],
    Good: [
        { label: "Great experience", value: "Great experience, professional and reliable" },
        { label: "Excellent service", value: "Excellent service, smooth process" },
        { label: "Very satisfied", value: "Very satisfied, would recommend" }
    ],
    Excellent: [
        { label: "Very satisfied", value: "Very satisfied with the service. The team was professional, responsive, and delivered exactly as promised." },
        { label: "Great experience", value: "Great experience overall. Smooth communication and timely delivery." },
        { label: "Excellent service", value: "Excellent service. I would definitely recommend them to others." }
    ]
};


    ratings.forEach(rating => {
        rating.addEventListener('click', function () {
            ratings.forEach(r => r.classList.remove('active'));
            this.classList.add('active');

            const selectedFeedback = this.getAttribute('data-feedback');

            // Reset dropdown
            templateSelect.innerHTML = '<option value="">Select a reason</option>';
            templateSelect.style.display = 'block';

            // Fill dropdown options
           templates[selectedFeedback].forEach(item => {
    const option = document.createElement('option');
    option.value = item.value;
    option.textContent = item.label;
    templateSelect.appendChild(option);
});


            // Set main feedback value (rating)
            feedbackTextarea.value = selectedFeedback;
        });
    });

    templateSelect.addEventListener('change', function () {
        if (this.value !== "") {
            feedbackTextarea.value = this.value;
        }
    });
</script>

</body>
</html>
