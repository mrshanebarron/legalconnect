<?php

namespace App\Http\Controllers;

class AdvocateController extends Controller
{
    private function advocates()
    {
        return [
            ['id'=>1,'name'=>'Adv. Priya Sharma','photo'=>null,'city'=>'Mumbai','state'=>'Maharashtra','practice'=>['Criminal Law','Constitutional Law'],'court_level'=>'High Court','experience'=>14,'bar_council'=>'BCI/MAH/2012/04521','rating'=>4.9,'reviews'=>127,'cases_won'=>342,'fee_range'=>'₹15,000 - ₹50,000','verified'=>true,'languages'=>['Hindi','English','Marathi'],'bio'=>'Senior criminal defense advocate specializing in white-collar crime and constitutional rights. Former Additional Public Prosecutor.'],
            ['id'=>2,'name'=>'Adv. Rajesh Kumar','photo'=>null,'city'=>'Delhi','state'=>'Delhi','practice'=>['Corporate Law','Tax Law'],'court_level'=>'Supreme Court','experience'=>22,'bar_council'=>'BCI/DEL/2004/01892','rating'=>4.8,'reviews'=>89,'cases_won'=>518,'fee_range'=>'₹25,000 - ₹1,00,000','verified'=>true,'languages'=>['Hindi','English'],'bio'=>'Senior advocate practicing before the Supreme Court of India. Expertise in complex corporate disputes and taxation matters.'],
            ['id'=>3,'name'=>'Adv. Meera Nair','photo'=>null,'city'=>'Bangalore','state'=>'Karnataka','practice'=>['Family Law','Property Law'],'court_level'=>'District Court','experience'=>8,'bar_council'=>'BCI/KAR/2018/07234','rating'=>4.7,'reviews'=>64,'cases_won'=>189,'fee_range'=>'₹8,000 - ₹25,000','verified'=>true,'languages'=>['English','Kannada','Malayalam'],'bio'=>'Compassionate family law practitioner with expertise in divorce, custody, and domestic violence cases.'],
            ['id'=>4,'name'=>'Adv. Arjun Patel','photo'=>null,'city'=>'Ahmedabad','state'=>'Gujarat','practice'=>['Civil Law','Consumer Law'],'court_level'=>'High Court','experience'=>16,'bar_council'=>'BCI/GUJ/2010/03456','rating'=>4.6,'reviews'=>102,'cases_won'=>278,'fee_range'=>'₹10,000 - ₹40,000','verified'=>true,'languages'=>['Hindi','English','Gujarati'],'bio'=>'Seasoned civil litigator handling complex property disputes, contract breaches, and consumer protection matters.'],
            ['id'=>5,'name'=>'Adv. Ananya Reddy','photo'=>null,'city'=>'Hyderabad','state'=>'Telangana','practice'=>['Cyber Law','Intellectual Property'],'court_level'=>'High Court','experience'=>6,'bar_council'=>'BCI/TEL/2020/09871','rating'=>4.9,'reviews'=>43,'cases_won'=>87,'fee_range'=>'₹12,000 - ₹35,000','verified'=>true,'languages'=>['English','Telugu','Hindi'],'bio'=>'Tech-savvy advocate specializing in cybercrime, data privacy, and intellectual property rights in the digital economy.'],
            ['id'=>6,'name'=>'Adv. Sanjay Mishra','photo'=>null,'city'=>'Lucknow','state'=>'Uttar Pradesh','practice'=>['Criminal Law','Labour Law'],'court_level'=>'District Court','experience'=>19,'bar_council'=>'BCI/UP/2007/02345','rating'=>4.5,'reviews'=>156,'cases_won'=>421,'fee_range'=>'₹5,000 - ₹20,000','verified'=>true,'languages'=>['Hindi','English','Urdu'],'bio'=>'Experienced criminal and labour law advocate. Strong track record in workers\' rights and criminal defense.'],
            ['id'=>7,'name'=>'Adv. Kavitha Iyer','photo'=>null,'city'=>'Chennai','state'=>'Tamil Nadu','practice'=>['Banking Law','Corporate Law'],'court_level'=>'High Court','experience'=>11,'bar_council'=>'BCI/TN/2015/06789','rating'=>4.8,'reviews'=>71,'cases_won'=>165,'fee_range'=>'₹15,000 - ₹45,000','verified'=>true,'languages'=>['English','Tamil','Hindi'],'bio'=>'Banking and corporate law specialist. Regular counsel for multiple nationalised banks and NBFCs.'],
            ['id'=>8,'name'=>'Adv. Vikram Singh','photo'=>null,'city'=>'Chandigarh','state'=>'Punjab','practice'=>['Property Law','Civil Law'],'court_level'=>'Supreme Court','experience'=>25,'bar_council'=>'BCI/PUN/2001/00987','rating'=>4.7,'reviews'=>198,'cases_won'=>612,'fee_range'=>'₹20,000 - ₹75,000','verified'=>true,'languages'=>['Hindi','English','Punjabi'],'bio'=>'Senior Supreme Court advocate with 25 years of experience in property and civil disputes across North India.'],
        ];
    }

    public function search()
    {
        $advocates = $this->advocates();
        $cities = ['Mumbai','Delhi','Bangalore','Chennai','Hyderabad','Kolkata','Pune','Ahmedabad','Jaipur','Lucknow','Chandigarh','Kochi'];
        $areas = ['Criminal Law','Civil Law','Family Law','Corporate Law','Tax Law','Property Law','Labour Law','Consumer Law','Intellectual Property','Constitutional Law','Banking Law','Cyber Law'];
        $courts = ['Supreme Court','High Court','District Court','Tribunal'];
        return view('advocates.search', compact('advocates', 'cities', 'areas', 'courts'));
    }

    public function index()
    {
        $advocates = $this->advocates();
        return view('advocates.index', compact('advocates'));
    }

    public function show($id)
    {
        $advocates = $this->advocates();
        $advocate = collect($advocates)->firstWhere('id', (int)$id) ?? $advocates[0];

        $recentCases = [
            ['title'=>'State vs. Mehta — Criminal Defense','result'=>'Acquitted','year'=>'2025','court'=>'Mumbai High Court'],
            ['title'=>'Property Dispute — Sharma Estate','result'=>'Favorable Settlement','year'=>'2025','court'=>'District Court Mumbai'],
            ['title'=>'Writ Petition — Fundamental Rights','result'=>'Petition Allowed','year'=>'2024','court'=>'Bombay High Court'],
        ];

        $reviews = [
            ['author'=>'Rahul M.','rating'=>5,'text'=>'Extremely professional and knowledgeable. Got me acquitted in a complex case. Highly recommend.','date'=>'Jan 2026'],
            ['author'=>'Priya S.','rating'=>5,'text'=>'Very thorough preparation and excellent courtroom presence. Kept me informed throughout.','date'=>'Dec 2025'],
            ['author'=>'Amit K.','rating'=>4,'text'=>'Good advocate. Slightly delayed communication but the results spoke for themselves.','date'=>'Nov 2025'],
        ];

        return view('advocates.show', compact('advocate', 'recentCases', 'reviews'));
    }
}
