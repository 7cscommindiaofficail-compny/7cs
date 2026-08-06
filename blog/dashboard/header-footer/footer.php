    <script>
        function Myfunction() {
        var emailInput = document.getElementById("emailInput").value;
        var newsletter = document.getElementById("newsletter").value;
        if (emailInput === "") {
          alert("Please Fill Email");
          return false;
        } else if (newsletter === "") {
          alert("Please Fill Subject");
          return false;
        } else {
          return true;
        }
      }
  </script>

<!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/navbar.js" type="text/javascript"></script>
</body>
</html>