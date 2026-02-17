<?php

namespace App\Http\Controllers;

class CaseController extends Controller
{
    private function cases()
    {
        return [
            ['id'=>1,'title'=>'Property Inheritance Dispute — Patna','area'=>'Property Law','court'=>'District Court','city'=>'Patna','budget'=>'₹15,000 - ₹30,000','urgency'=>'high','posted'=>'2 hours ago','proposals'=>4,'status'=>'open','description'=>'Family property dispute involving ancestral land. Need advocate experienced in Hindu succession law.'],
            ['id'=>2,'title'=>'Wrongful Termination — IT Company, Bangalore','area'=>'Labour Law','court'=>'Labour Tribunal','city'=>'Bangalore','budget'=>'₹10,000 - ₹20,000','urgency'=>'medium','posted'=>'6 hours ago','proposals'=>7,'status'=>'open','description'=>'Terminated without notice from IT company. Seeking compensation and reinstatement.'],
            ['id'=>3,'title'=>'Divorce & Custody — Mumbai','area'=>'Family Law','court'=>'Family Court','city'=>'Mumbai','budget'=>'₹20,000 - ₹50,000','urgency'=>'high','posted'=>'1 day ago','proposals'=>12,'status'=>'open','description'=>'Contested divorce with child custody dispute. Need sensitive and experienced family law advocate.'],
            ['id'=>4,'title'=>'GST Assessment Challenge — Delhi','area'=>'Tax Law','court'=>'High Court','city'=>'Delhi','budget'=>'₹25,000 - ₹60,000','urgency'=>'medium','posted'=>'1 day ago','proposals'=>3,'status'=>'open','description'=>'Challenging GST assessment order. Complex tax computation dispute with significant amount involved.'],
            ['id'=>5,'title'=>'Consumer Product Liability — Hyderabad','area'=>'Consumer Law','court'=>'Consumer Forum','city'=>'Hyderabad','budget'=>'₹5,000 - ₹15,000','urgency'=>'low','posted'=>'3 days ago','proposals'=>9,'status'=>'open','description'=>'Defective product caused injury. Seeking compensation from manufacturer and retailer.'],
            ['id'=>6,'title'=>'Software Patent Filing — Pune','area'=>'Intellectual Property','court'=>'Patent Office','city'=>'Pune','budget'=>'₹30,000 - ₹80,000','urgency'=>'medium','posted'=>'4 days ago','proposals'=>5,'status'=>'in_review','description'=>'Need advocate to file and prosecute software patent application with Indian Patent Office.'],
            ['id'=>7,'title'=>'Criminal Bail Application — Jaipur','area'=>'Criminal Law','court'=>'District Court','city'=>'Jaipur','budget'=>'₹8,000 - ₹15,000','urgency'=>'high','posted'=>'5 hours ago','proposals'=>6,'status'=>'open','description'=>'Urgent bail application needed. Accused in custody under NDPS Act sections.'],
            ['id'=>8,'title'=>'Corporate Merger Agreement — Chennai','area'=>'Corporate Law','court'=>'NCLT','city'=>'Chennai','budget'=>'₹50,000 - ₹2,00,000','urgency'=>'low','posted'=>'1 week ago','proposals'=>2,'status'=>'in_review','description'=>'Two mid-size companies merging. Need advocate for due diligence, NCLT filing, and regulatory compliance.'],
        ];
    }

    public function create() { return view('cases.create'); }

    public function index()
    {
        $cases = $this->cases();
        return view('cases.index', compact('cases'));
    }

    public function show($id)
    {
        $cases = $this->cases();
        $case = collect($cases)->firstWhere('id', (int)$id) ?? $cases[0];

        $proposals = [
            ['advocate'=>'Adv. Priya Sharma','city'=>'Mumbai','experience'=>14,'rating'=>4.9,'fee'=>'₹25,000','message'=>'I have handled 40+ property inheritance cases in Bihar courts. My approach would be to first verify the documentation...','time'=>'1 hour ago'],
            ['advocate'=>'Adv. Vikram Singh','city'=>'Chandigarh','experience'=>25,'rating'=>4.7,'fee'=>'₹35,000','message'=>'With 25 years of experience in property disputes, I can offer strategic guidance. Let me review the land records first...','time'=>'3 hours ago'],
            ['advocate'=>'Adv. Sanjay Mishra','city'=>'Lucknow','experience'=>19,'rating'=>4.5,'fee'=>'₹18,000','message'=>'I practice regularly in Patna courts and understand the local legal landscape. Happy to take this case forward...','time'=>'5 hours ago'],
        ];

        return view('cases.show', compact('case', 'proposals'));
    }
}
