/*====================================================
 AL FAJR FOUNDATION
 ABOUT SECTION
 Premium Animation
====================================================*/

document.addEventListener("DOMContentLoaded", () => {

    /*==========================================
      REVEAL ANIMATION
    ==========================================*/

    const revealItems = document.querySelectorAll(
        ".about-story, .feature-card, .about-stat, .about-cta"
    );

    revealItems.forEach(item => {

        item.style.opacity = "0";
        item.style.transform = "translateY(60px)";
        item.style.transition =
            "all .9s cubic-bezier(.2,.65,.2,1)";

    });

    const revealObserver = new IntersectionObserver(

        entries => {

            entries.forEach(entry => {

                if(entry.isIntersecting){

                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";

                    revealObserver.unobserve(entry.target);

                }

            });

        },

        {
            threshold:0.15
        }

    );

    revealItems.forEach(item=>{

        revealObserver.observe(item);

    });





    /*==========================================
      COUNTER ANIMATION
    ==========================================*/

    const counters=document.querySelectorAll(".counter");

    const counterObserver=new IntersectionObserver(

        entries=>{

            entries.forEach(entry=>{

                if(!entry.isIntersecting) return;

                animateCounter(entry.target);

                counterObserver.unobserve(entry.target);

            });

        },

        {
            threshold:.6
        }

    );

    counters.forEach(counter=>{

        counterObserver.observe(counter);

    });





    function animateCounter(el){

        const original=el.innerText.trim();

        const number=parseInt(original.replace(/\D/g,""));

        const suffix=original.replace(/[0-9]/g,"");

        let current=0;

        const duration=1800;

        const step=Math.max(1,Math.ceil(number/90));

        const timer=setInterval(()=>{

            current+=step;

            if(current>=number){

                current=number;

                clearInterval(timer);

            }

            el.innerText=current+suffix;

        },duration/90);

    }






    /*==========================================
      FLOATING CTA
    ==========================================*/

    const cta=document.querySelector(".about-cta");

    if(cta){

        window.addEventListener("mousemove",(e)=>{

            const x=(window.innerWidth/2-e.clientX)/90;

            const y=(window.innerHeight/2-e.clientY)/90;

            cta.style.transform=

                `translate(${x}px,${y}px)`;

        });

    }

});