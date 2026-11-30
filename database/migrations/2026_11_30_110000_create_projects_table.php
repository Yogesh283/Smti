<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('title_hi');
            $table->string('title_en');
            $table->string('lead_hi')->nullable();
            $table->string('lead_en')->nullable();
            $table->text('summary_hi')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('detail_hi')->nullable();
            $table->text('detail_en')->nullable();
            $table->text('progress_hi')->nullable();
            $table->text('progress_en')->nullable();
            $table->string('image_path')->nullable();
            $table->string('color', 20)->default('#0b3f91');
            $table->string('status', 20)->default('preparation'); // running|upcoming|preparation
            $table->boolean('show_donate')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        $now = now();
        $rows = [
            ['slug' => 'ram-mandir', 'sort_order' => 1, 'title_hi' => 'श्रीराम मंदिर निर्माण', 'title_en' => 'Shri Ram Mandir construction', 'lead_hi' => 'लंगापुरा आष्टा में मंदिर निर्माण', 'lead_en' => 'Mandir construction at Langapura Ashta', 'summary_hi' => 'श्रीराम मंदिर निर्माण हेतु सहयोग — राशि या वस्तु दान से जुड़ें।', 'summary_en' => 'Support Mandir construction — donate money or materials.', 'color' => '#c8880b', 'status' => 'running', 'show_donate' => true, 'image_path' => 'images/services/ram-mandir.jpg'],
            ['slug' => 'vivah', 'sort_order' => 2, 'title_hi' => 'सामूहिक विवाह सम्मेलन', 'title_en' => 'Community marriage conference', 'lead_hi' => 'सम्मान और संबल', 'lead_en' => 'Dignity and support', 'summary_hi' => 'पात्र परिवारों के लिए सादगीपूर्ण सामूहिक विवाह सहयोग।', 'summary_en' => 'Simple, dignified mass-marriage support for eligible families.', 'color' => '#e03131', 'status' => 'upcoming', 'show_donate' => false, 'image_path' => 'images/services/vivah.jpg'],
            ['slug' => 'dharamshala', 'sort_order' => 3, 'title_hi' => 'समाज की अपनी धर्मशाला', 'title_en' => 'Community dharamshala', 'lead_hi' => 'सामुदायिक स्थान', 'lead_en' => 'Community space', 'summary_hi' => 'बैठक, कार्यक्रम और सामाजिक गतिविधियों का केंद्र।', 'summary_en' => 'A hub for meetings, programmes and community activities.', 'color' => '#0b3f91', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/dharamshala.jpg'],
            ['slug' => 'shiksha', 'sort_order' => 4, 'title_hi' => 'शिक्षा एवं छात्रवृत्ति', 'title_en' => 'Education & scholarships', 'lead_hi' => 'पढ़ाई जारी रहे', 'lead_en' => 'Keep studies going', 'summary_hi' => 'विद्यार्थियों को शिक्षा सामग्री और मार्गदर्शन सहायता।', 'summary_en' => 'Study material and guidance support for students.', 'color' => '#7c3aed', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/shiksha.jpg'],
            ['slug' => 'gaushala', 'sort_order' => 5, 'title_hi' => 'गौशाला एवं गौसेवा', 'title_en' => 'Gaushala & cow care', 'lead_hi' => 'देखभाल और करुणा', 'lead_en' => 'Care and compassion', 'summary_hi' => 'पशुओं के संरक्षण और कल्याण का प्रयास।', 'summary_en' => 'Effort for animal protection and welfare.', 'color' => '#0891b2', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/gaushala.jpg'],
            ['slug' => 'ann', 'sort_order' => 6, 'title_hi' => 'दैनिक अन्न सेवा एवं लंगर', 'title_en' => 'Daily food service & langar', 'lead_hi' => 'भोजन और सम्मान', 'lead_en' => 'Meals with dignity', 'summary_hi' => 'जरूरतमंदों के लिए नियमित भोजन सहायता की दिशा।', 'summary_en' => 'Towards regular meal support for people in need.', 'color' => '#15803d', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/ann.jpg'],
            ['slug' => 'mahila', 'sort_order' => 7, 'title_hi' => 'महिला स्वावलंबन एवं कौशल विकास', 'title_en' => 'Women’s self-reliance & skills', 'lead_hi' => 'कौशल और अवसर', 'lead_en' => 'Skills and opportunity', 'summary_hi' => 'प्रशिक्षण, स्वरोजगार जानकारी और आत्मनिर्भरता।', 'summary_en' => 'Training, self-employment info and confidence building.', 'color' => '#db2777', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/mahila.jpg'],
            ['slug' => 'vriddh', 'sort_order' => 8, 'title_hi' => 'वृद्धाश्रम एवं वरिष्ठ सेवा', 'title_en' => 'Elder home & senior care', 'lead_hi' => 'सम्मान और अपनापन', 'lead_en' => 'Respect and belonging', 'summary_hi' => 'बुजुर्गों के लिए सहायता और सम्मानजनक जीवन।', 'summary_en' => 'Support and dignity for senior citizens.', 'color' => '#b45309', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/vriddh.jpg'],
            ['slug' => 'kalyan', 'sort_order' => 9, 'title_hi' => 'समाज कल्याण एवं परिवार सहायता', 'title_en' => 'Welfare & family support', 'lead_hi' => 'कठिन समय में साथ', 'lead_en' => 'Support in hard times', 'summary_hi' => 'पात्र परिवारों तक योजनाबद्ध सहयोग पहुँचाना।', 'summary_en' => 'Planned support for eligible families.', 'color' => '#4f46e5', 'status' => 'preparation', 'show_donate' => false, 'image_path' => 'images/services/kalyan.jpg'],
            ['slug' => 'project-10', 'sort_order' => 10, 'title_hi' => 'दसवाँ स्वीकृत प्रोजेक्ट', 'title_en' => 'Tenth approved project', 'lead_hi' => 'एडमिन द्वारा निर्धारित', 'lead_en' => 'Defined by admin', 'summary_hi' => 'एडमिन पैनल से नाम, विवरण और स्थिति अपडेट करें।', 'summary_en' => 'Update name, details and status from the admin panel.', 'color' => '#334155', 'status' => 'preparation', 'show_donate' => false, 'image_path' => null],
        ];

        foreach ($rows as $row) {
            DB::table('projects')->insert(array_merge($row, [
                'detail_hi' => $row['summary_hi'],
                'detail_en' => $row['summary_en'],
                'progress_hi' => $row['status'] === 'running' ? 'कार्य प्रगति पर है।' : null,
                'progress_en' => $row['status'] === 'running' ? 'Work is in progress.' : null,
                'is_active' => true,
                'is_public' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
