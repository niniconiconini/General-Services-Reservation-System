<?php
    include "includes/topheader.php";
    include "includes/navbar.php";

    if(isset($_GET['page']))
    {

        $page = $_GET['page'];
        switch($page)
        {

            case 'GS Office':
                include "includes/1homepage/homepage.php";
                include "includes/1homepage/sister.php";
                break;
            
            case 'About Us':
                include "includes/2about/about.php";
                break;

            case 'Reservations':
                include "includes/3reservations/reservations.php";
                break;

            case 'Facilities':
                include "includes/3reservations/reservations.php";
                include "includes/3reservations/facilities/facilities.php";
                include "includes/3reservations/facilities/foundershall.php";
                include "includes/3reservations/facilities/gym.php";
                break;
            
            case 'Equipments':
                include "includes/3reservations/reservations.php";
                include "includes/3reservations/equipments/equipments.php";
                include "includes/3reservations/equipments/pc.php";
                include "includes/3reservations/equipments/projector.php";
                break;

            case 'Laboratories':
                include "includes/3reservations/reservations.php";
                include "includes/3reservations/laboratories/laboratories.php";
                include "includes/3reservations/laboratories/hmtm.php";
                include "includes/3reservations/laboratories/music.php";
                break;

            case 'Materials':
                include "includes/3reservations/reservations.php";
                include "includes/3reservations/materials/materials.php";
                include "includes/3reservations/materials/stage.php";
                include "includes/3reservations/materials/table.php";
                break;

            case 'Our Clients':
                include "includes/4ourclients/ourclients.php";
                break;

            case 'Feedback':
                include "includes/5feedback/feedback.php";
                break;

            case 'Blogs':
                include "includes/5feedback/feedback.php";
                include "includes/5feedback/blog.php";
                include "includes/5feedback/blogs/blog1.php";
                break;

            case 'Reviews':
                include "includes/5feedback/feedback.php";
                include "includes/5feedback/Reviews.php";
                break;

            case 'News':
                include "includes/5feedback/feedback.php";
                include "includes/5feedback/news.php";
                include "includes/5feedback/news/news1.php";
                break;

            case 'Talk to Us!':
                include "includes/6contact/contact.php";
                break;

            case 'Submit':
                include "includes/6contact/contactconfirm.php";
                break;

            case 'Register':
                include "includes/7register/register.php";
                break;

            case 'Sign in':
                include "includes/7register/signin.php";
                break;

            case 'Create Account':
                include "includes/7register/regconfirm.php";
                break;

            case 'Reserve Now':
                include "includes/3reservations/reservationform.php";
                break;

            case 'Create Reservation':
                include "includes/3reservations/reservationconfirm.php";
                break;

        }

    }

    else
    {

        include "includes/1homepage/homepage.php";
        include "includes/1homepage/sister.php";

    }

    include "includes/footer.php";

?>