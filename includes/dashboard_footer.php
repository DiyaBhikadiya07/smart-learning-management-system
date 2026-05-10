    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Theme Toggle

const toggleBtn =
    document.getElementById("themeToggle");

// Load Theme

if(localStorage.getItem("theme") === "dark"){

    document.body.classList.add("dark-mode");
}

// Toggle Click

toggleBtn.addEventListener("click", function(){

    document.body.classList.toggle("dark-mode");

    // Save Theme

    if(document.body.classList.contains("dark-mode")){

        localStorage.setItem("theme","dark");

    }else{

        localStorage.setItem("theme","light");
    }

});
</script>

</body>
</html>