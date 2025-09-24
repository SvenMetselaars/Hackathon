<?php
include("inc/Functions.php");
htmlHead("Start");
?>
<div class="indexPage-coursePage_selectPath">
    <h1 class="indexPage-coursePage_explainWTD">Select your path</h1>
    <div>
        <h1>BOL-Student</h1>
        <ul>
            <li>€150,- Gross per month for internships equal to or more than 15 hours per working week.</li>
            <li>€100,- Gross per month for internships less than 15 hours per working week.</li>
        </ul>
        <div class="indexPage-coursePage_selectPathNextHyperlink">
            <a href="courses.php?path=BOLST">Select this path</a>
        </div>
    </div>
    <div>
        <h1>Accompaniment BOL-Student</h1>
        <ul>
            <li>€115,- Gross per month for internships equal to or more than 15 hours per working week.</li>
            <li>€80,- Gross per month for internships less than 15 hours per working week.</li>
            <li>
                <a class="links" target="_blank" href="https://www.ssfh.nl/werkgevers/stages/vergoeding">
                    (NL)Vergoedingen stagiair en praktijkbegeleider | SSFH
                </a>
            </li>
        </ul>
        <div class="indexPage-coursePage_selectPathNextHyperlink">
            <a href="courses.php?path=ACCBOLST">Select this path</a>
        </div>
    </div>
    <div>
        <h1>BBL-Student (Pilot)</h1>
        <ul>
            <li>€150,- Gross per month for BBL students (In some cases this may already be included in the salary).</li>
        </ul>
        <h3>Course Costs</h3>
        <ul>
            <li>Annual course costs has a maximum of €654,-</li>
            <li>
                <a class="links" target="_blank" href="https://www.ssfh.nl/werkgevers/stages/vergoeding">
                    (NL)Vergoedingen stagiair en praktijkbegeleider | SSFH
                </a>
            </li>
        </ul>
        <div class="indexPage-coursePage_selectPathNextHyperlink">
            <a href="courses.php?path=BBLSTPLT">Select this path</a>
        </div>
    </div>
    <div>
        <h1>Accompaniment BBL-Student</h1>
        <ul>
            <li>€115,- Gross per month for the practical guidance of the BBL student.<br />
                <a class="links" target="_blank" href="https://www.ssfh.nl/werkgevers/stages/vergoeding">
                    (NL)Vergoedingen stagiair en praktijkbegeleider | SSFH
                </a>
            </li>
            <li>€2,700,- maximum per year subsidy for practical learning on top of the €115,- per month.<br />
                <a class="links" target="_blank" href="https://www.rvo.nl/subsidies-financiering/praktijkleren">
                    (NL)Subsidieregeling praktijkleren (rvo.nl)
                </a>
            </li>
        </ul>
        <div class="indexPage-coursePage_selectPathNextHyperlink">
            <a href="courses.php?path=ACCBBLST">Select this path</a>
        </div>
    </div>
    <div>
        <h1>Practical Learning Third Path</h1>
        <ul>
            <li>MBO course in the third learning path</li>
            <li>Other education ((NL)OVO)</li>
            <li>Other courses part-time ((NL)ODT)</li>
        </ul>
        <div class="indexPage-coursePage_selectPathNextHyperlink">
            <a href="courses.php?path=PRACTICLEARNTHRDPATH">Select this path</a>
        </div>
    </div>  
    <div id="indexPage-coursePage_selectPathLastDiv">
            A student is a person who just started working, a job seeker<br />or a worker who is at risk of becoming unemployed.<br />
            <a class="links" target="_blank" href="https://www.rvo.nl/subsidies-financiering/praktijkleren-derde-leerweg">
                (NL)Subsidieregeling praktijkleren in de derde leerweg (rvo.nl)
            </a>
    </div>
</div>
<?php
    htmlFoot();
?>