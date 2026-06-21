   const profilePanel = document.querySelector('.profilePanel');
    const profileIcon = document.getElementById('profileIcon');

        profileIcon.addEventListener('click' , function(){

            profilePanel.classList.add('profilePanelVisible');

        });

    const exitBtn = document.getElementById('exit');

        exitBtn.addEventListener('click' , function(){

            profilePanel.classList.remove('profilePanelVisible');

        });