const searchBar = document.getElementById('searchBar');
const postContainers = document.querySelectorAll('.postContainer');

searchBar.addEventListener('input', function(){

    const searchInput = searchBar.value.toLowerCase();

    postContainers.forEach(function(postContainer){

        if(postContainer.textContent.toLowerCase().includes(searchInput)){
            postContainer.style.display = "block";
            
        }else{
            postContainer.style.display = "none"
        }

    });

});

