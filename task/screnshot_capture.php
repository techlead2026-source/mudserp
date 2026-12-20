<script>
  // Define your functions
function randomInterval(min, max) {
  console.log(min)
  console.log(max)
  return Math.floor(Math.random() * (max - min + 1) + min);
}

function myFunction() {
  console.log("Function called at " + new Date());
}

function startRandomInterval() {
  function runFunctionWithRandomInterval() {
    myFunction(); // Call your function here

    // Schedule the next execution with a random interval
    var interval = randomInterval(20000, 50000); // Random interval between 1 and 5 seconds
    setTimeout(runFunctionWithRandomInterval, interval);
  }

  // Initial call to start the process
  runFunctionWithRandomInterval();
}

// Start the random interval
startRandomInterval();


</script>