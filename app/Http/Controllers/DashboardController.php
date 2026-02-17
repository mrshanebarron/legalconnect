<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function litigant()
    {
        $myCases = [
            ['title'=>'Property Dispute — Patna','status'=>'open','proposals'=>4,'posted'=>'2 hours ago'],
            ['title'=>'Consumer Complaint — Hyderabad','status'=>'in_progress','advocate'=>'Adv. Ananya Reddy','next_hearing'=>'Mar 05, 2026'],
            ['title'=>'Rental Agreement Dispute','status'=>'resolved','advocate'=>'Adv. Arjun Patel','resolved'=>'Jan 2026'],
        ];
        return view('pages.dashboard-litigant', compact('myCases'));
    }

    public function advocate()
    {
        $stats = ['active_cases'=>8,'proposals_sent'=>23,'win_rate'=>'89%','earnings_mtd'=>'₹1,85,000','profile_views'=>342,'response_rate'=>'96%'];
        $activeCases = [
            ['title'=>'Divorce & Custody — Mumbai','client'=>'Neha K.','next_hearing'=>'Feb 22, 2026','status'=>'active'],
            ['title'=>'Property Dispute — Pune','client'=>'Ramesh D.','next_hearing'=>'Mar 01, 2026','status'=>'active'],
            ['title'=>'Consumer Complaint — Mumbai','client'=>'Suresh P.','next_hearing'=>'Feb 28, 2026','status'=>'active'],
        ];
        $newCases = [
            ['title'=>'Criminal Bail — Jaipur','area'=>'Criminal Law','budget'=>'₹8K-15K','match'=>92],
            ['title'=>'Wrongful Termination — Bangalore','area'=>'Labour Law','budget'=>'₹10K-20K','match'=>85],
            ['title'=>'GST Challenge — Delhi','area'=>'Tax Law','budget'=>'₹25K-60K','match'=>78],
        ];
        return view('pages.dashboard-advocate', compact('stats', 'activeCases', 'newCases'));
    }

    public function admin()
    {
        $stats = ['total_advocates'=>12400,'total_litigants'=>48200,'active_cases'=>3420,'revenue_mtd'=>'₹24.8L','disputes'=>12,'pending_verifications'=>34];
        return view('pages.dashboard-admin', compact('stats'));
    }
}
