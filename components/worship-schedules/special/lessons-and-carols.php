<?php
require_once __DIR__ . '/../base.php';

class LessonsAndCarolsSchedule extends WorshipSchedule {
    public function __construct() {
        $this->addAnnouncement('Join our <a href="http://visitor.r20.constantcontact.com/d.jsp?llr=56u4hgcab&p=oi&m=1101868815294&sit=qgg7clycb&f=eb928dd1-e1c1-442e-a385-dca142ab5c8e">e-news</a> list for weekly updates!');

        $this->scheduleData = [
            ['time' => '10:00 AM', 'description' => 'COMBINED SERVICE, December 27th: Christmas Lessons & Carols'],
            ['description' => 'This is our only service on December 27th (no 8:00 AM, 9:30 AM JOY!, or 10:30 AM services)'],
        ];
    }
}
