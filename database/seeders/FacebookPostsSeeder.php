<?php

namespace Database\Seeders;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacebookPostsSeeder extends Seeder
{
    public function run(): void
    {
        Post::query()->delete();

        collect($this->posts())
            ->map(function (array $post, int $index) {
                $title = trim($post['title']);
                $body = trim($post['text']);
                $excerpt = $post['excerpt'] ?? $this->excerptFromText($body, $title);
                $slugAr = Str::slug($title, '-', 'ar').'-'.($index + 1);
                $slugEn = Str::slug($title).'-'.($index + 1);

                return [
                    'slug' => $slugEn,
                    'slug_ar' => $slugAr,
                    'slug_en' => $slugEn,
                    'title' => ['ar' => $title, 'en' => $title],
                    'excerpt' => ['ar' => $excerpt, 'en' => $excerpt],
                    'content' => ['ar' => nl2br(e($body)), 'en' => nl2br(e($body))],
                    'meta' => [
                        'image_url' => $post['image_url'],
                        'facebook_url' => $post['facebook_url'],
                        'likes' => $post['likes'],
                        'comments' => $post['comments'],
                        'shares' => $post['shares'],
                        'source' => 'facebook',
                    ],
                    'published_at' => Carbon::parse($post['published_at']),
                    'is_published' => true,
                    'is_featured' => $index === 0,
                ];
            })
            ->each(fn (array $attributes) => Post::query()->create($attributes));
    }

    private function excerptFromText(string $text, string $title): string
    {
        $lines = collect(preg_split("/\r\n|\n|\r/", $text) ?: [])
            ->map(fn (?string $line) => trim((string) $line))
            ->filter()
            ->values();

        $excerpt = $lines
            ->reject(fn (string $line, int $index) => $index === 0 && $line === $title)
            ->first()
            ?? $title;

        return Str::limit($excerpt, 220);
    }

    private function posts(): array
    {
        return [
            [
                'title' => '"تمكين" تبدأ أولى مراحلها: دعوة للترشح لبرامج التدريب والتطوير الوظيفي',
                'text' => "\"تمكين\" تبدأ أولى مراحلها: دعوة للترشح لبرامج التدريب والتطوير الوظيفي\n\nفي إطار المباشرة بتنفيذ مبادرة “تمكين” للتدريب والتطوير الوظيفي، وبرعاية حكومة الوحدة الوطنية، تُعلن وزارة الخدمة المدنية، بتنظيم المعهد الوطني للإدارة، عن فتح باب الترشيح أمام كافة الوزارات والهيئات والمؤسسات العامة، للمشاركة في البرامج التدريبية التالية:\nبرنامج القانون الإداري وعلاقات العمل والتشريعات المالية\nموعد التنفيذ: 2026/4/19\nالعدد المخصص: (3) موظفين عن كل جهة\nالعدد المستهدف: 180 موظف\n\nبرنامج إعداد المراسلات والتقارير الإدارية\nموعد التنفيذ: 2026/4/19\nالعدد المخصص: (3) موظفين عن كل جهة\nالعدد المستهدف: 180 موظف.\n\nنأمل من الجهات سرعة موافاتنا بالترشيحات وفق الآلية المعتمدة، لضمان مشاركة موظفيها ضمن البرامج المذكورة.\n\n#وزارة_الخدمة_المدنية\n#المعهد_الوطني_للإدارة\n#مبادرة_تمكين",
                'image_url' => 'https://scontent-lga3-2.xx.fbcdn.net/v/t39.30808-6/667874684_894981906904640_5652954758144919469_n.jpg?stp=dst-jpg_s720x720_tt6&_nc_cat=107&ccb=1-7&_nc_sid=7b2446&_nc_ohc=lyHOwZpQB_4Q7kNvwG6etNu&_nc_oc=AdqeQsxiLvuT58jHt3eg45mXQ2un0paDJklWd7g4Pic95U-rjcO5d8OBOQL1A-dxycc&_nc_zt=23&_nc_ht=scontent-lga3-2.xx&_nc_gid=BQnjkYwO1dRz4oC8UAMrRQ&_nc_ss=7a389&oh=00_Af00I5NHAFQvpIpeP_ACv6ePzF_tdAjMsmJV2mW9tSMuJw&oe=69E15813',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02LfTwegHrh4sn5V17bvvDWRi3XU3CndBhjXtHnuc8dGpPuYbyyoqeBWXiqovhjNPPl',
                'likes' => 309,
                'comments' => 27,
                'shares' => 9,
                'published_at' => '2026-04-10 09:00:00',
            ],
            [
                'title' => 'الخدمة المدنية تبحث مع الثقافة تطوير القدرات الوظيفية وتنظيم الملاك الوظيفي',
                'text' => "الخدمة المدنية تبحث مع الثقافة تطوير القدرات الوظيفية وتنظيم الملاك الوظيفي\n\nطرابلس | 9 أبريل 2026\n\nعُقد بمقر وزارة الخدمة المدنية لقاء جمع معالي وزير الخدمة المدنية، الأستاذ عبد المنعم إبراهيم صالح، ومعالي وزير الثقافة الأستاذ سالم العالم، وذلك بحضور وكلاء الوزارة ووكيل وزارة الثقافة، لبحث سبل تطوير القدرات الوظيفية وتنظيم الملاك الوظيفي بقطاع الثقافة.\n\nوتناول اللقاء آليات تنفيذ مبادرة \"تمكين\" للتدريب والتطوير الوظيفي، حيث أكد معالي وزير الخدمة المدنية على أهمية ترشيح الكفاءات المستهدفة للاستفادة من البرنامج التدريبي المجاني، وضرورة التزام الموظفين بالمشاركة الفاعلة بما يسهم في رفع كفاءة الأداء المؤسسي.\n\nكما ناقش الاجتماع ملف اعتماد الملاك الوظيفي لوزارة الثقافة والجهات التابعة لها، حيث تم تكليف فريق فني مختص من وزارة الخدمة المدنية لتقديم الدعم والاستشارة الفنية، بما يضمن استكمال إجراءات إعداد واعتماد الملاكات وفق الأطر التنظيمية المعتمدة، وبما يعزز من كفاءة العمل الحكومي.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-lga3-2.xx.fbcdn.net/v/t39.30808-6/666901348_894682783601219_8384505078836940011_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=105&ccb=1-7&_nc_sid=7b2446&_nc_ohc=FHZGOwsj4OwQ7kNvwE3rZ8k&_nc_oc=AdoX29SCO3BcVc6VLqMsPmEdPWvkXeQG4bbB8ejkkcOQqKZHN2B2h6JKif7bE965LSE&_nc_zt=23&_nc_ht=scontent-lga3-2.xx&_nc_gid=BQnjkYwO1dRz4oC8UAMrRQ&_nc_ss=7a389&oh=00_Af2kJU052ZzE0kWX4wZjnMeu6hB6kpwY9DTZLfq8QIlbJA&oe=69E14F24',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0349oQNG7zPQP9oL16P2gj1rpvwq9cqXj3BuRjCjYocNM6rfmvrYdSqLCZTeqAFHbvl',
                'likes' => 491,
                'comments' => 41,
                'shares' => 4,
                'published_at' => '2026-04-09 18:00:00',
            ],
            [
                'title' => 'لقاء تنسيقي بين وزارتي الخدمة المدنية والبيئة لمناقشة الملاك الوظيفي ومبادرة "تمكين" للتدريب والتطوير الوظيفي',
                'text' => "لقاء تنسيقي بين وزارتي الخدمة المدنية والبيئة لمناقشة الملاك الوظيفي ومبادرة \"تمكين\" للتدريب والتطوير الوظيفي\n\nطرابلس | 8 أبريل 2026\n\nاستقبل معالي وزير الخدمة المدنية، السيد عبد المنعم إبراهيم صالح، بمكتبه بديوان الوزارة، معالي وزير البيئة، السيد إبراهيم منير، وذلك في إطار تعزيز التنسيق والتعاون بين الوزارتين.\n\nوتناول اللقاء مناقشة ملف تجديد الملاك الوظيفي لوزارة البيئة، والعمل على اعتماد الجهات التابعة لها، بما يسهم في تنظيم العمل ورفع كفاءة الأداء المؤسسي.\n\nكما تم التطرق إلى مبادرة “تمكين” للتدريب، والتطوير الوظيفي وسبل إشراك وزارة البيئة ضمن برامجها، بما يدعم تطوير الكوادر الوظيفية وتحسين مستوى الخدمات.\n\nوأكد معالي وزير الخدمة المدنية استعداد الوزارة لتقديم الاستشارة الفنية اللازمة لإعداد الملاك الوظيفي لوزارة البيئة، وفق الأطر والمعايير المعتمدة.\n\nويأتي هذا اللقاء ضمن الجهود المستمرة لتعزيز التكامل بين مؤسسات الدولة والارتقاء بالأداء الإداري.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-lga3-2.xx.fbcdn.net/v/t39.30808-6/662909058_894131700322994_3180755388878290978_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=105&ccb=1-7&_nc_sid=7b2446&_nc_ohc=ZMQPxeWUyOMQ7kNvwG2HQ7T&_nc_oc=AdpfrwxWkVdj5bY84Kaf94VXqdk3BWbH4fgazSJ9cCZCloz8Ho8zkQ8VPM4JhYtsGmE&_nc_zt=23&_nc_ht=scontent-lga3-2.xx&_nc_gid=BQnjkYwO1dRz4oC8UAMrRQ&_nc_ss=7a389&oh=00_Af0ZMF2mMA4G6XbW9kA_GkL0gWlfUEo9T1hiVoweNRpWeA&oe=69E14F29',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0zbHVX1BERxpPZJ543PjCubkzz2c37zMmDhaiy6qwvGgc77XKAVECbzcWvbZ5dnJUl',
                'likes' => 494,
                'comments' => 28,
                'shares' => 2,
                'published_at' => '2026-04-08 17:00:00',
            ],
            [
                'title' => 'وزير الخدمة المدنية يلتقي مديري مكاتب الخمس، العجيلات ورقدالين',
                'text' => "وزير الخدمة المدنية يلتقي مديري مكاتب الخمس، العجيلات ورقدالين\n\nطرابلس | 8 أبريل 2026\n\nالتقى معالي وزير الخدمة المدنية، السيد عبد المنعم إبراهيم صالح، بمديري مكاتب الخدمة المدنية بكل من الخمس، العجيلات ورقدالين، في إطار متابعة أوضاع المكاتب والوقوف على سير العمل بها.\n\nوناقش اللقاء أبرز الاحتياجات والتحديات التي تواجه هذه المكاتب، إلى جانب سبل دعمها، للقيام بمهامها على الوجه المطلوب.\n\nوأكد معاليه على أهمية تفعيل برامج التدريب الوظيفي، وضرورة انخراط المكاتب في مبادرة “تمكين”، من خلال استهداف الكوادر الإدارية ورفع كفاءتها، بما ينعكس إيجابًا على جودة الأداء.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-hou1-1.xx.fbcdn.net/v/t39.30808-6/663230061_894027310333433_7815409885895612149_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=104&ccb=1-7&_nc_sid=7b2446&_nc_ohc=PfUtvkB9trUQ7kNvwEAxlCb&_nc_oc=Adp_To0P-4jq-OH8SHrb6NlvYTYkZur-impBwpzWBHhyfQNzMXX7z7xbX5YydJdvALI&_nc_zt=23&_nc_ht=scontent-hou1-1.xx&_nc_gid=zxy1nm2jaw_zZoCIAhA4Mg&_nc_ss=7a389&oh=00_Af2YkSs-k5rfM49lgSwJloAUleWeeStLT8avdvPLbIn_FQ&oe=69E1531C',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02XHJRHXEymQSjhTNFXPX3XqM2hPSGRJox1eXeRbT9koN44MwfMUeLtifE6AAmitZal',
                'likes' => 306,
                'comments' => 31,
                'shares' => 5,
                'published_at' => '2026-04-08 16:00:00',
            ],
            [
                'title' => 'وزير الخدمة المدنية يستقبل مدير الشؤون الإدارية والمالية بمركز طرابلس لعلاج وتشخيص الأورام',
                'text' => "وزير الخدمة المدنية يستقبل مدير الشؤون الإدارية والمالية بمركز طرابلس لعلاج وتشخيص الأورام\n\nطرابلس | 8 أبريل 2026\n\nاستقبل معالي وزير الخدمة المدنية، السيد عبد المنعم إبراهيم صالح، مدير الشؤون الإدارية والمالية بمركز طرابلس لعلاج وتشخيص الأورام، السيد عمران المبروك، إلى جانب رئيس قسم الشؤون الإدارية بالمركز.\n\nوتناول اللقاء مناقشة إجراءات اعتماد الملاك الوظيفي للمركز، والعمل على استكمال المتطلبات اللازمة بما يسهم في تسهيل تقديم الخدمات وتعزيز كفاءة الأداء، بما يدعم نجاح المركز في أداء مهامه الحيوية.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-hou1-1.xx.fbcdn.net/v/t39.30808-6/668770155_894011463668351_4530577949771605355_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=108&ccb=1-7&_nc_sid=7b2446&_nc_ohc=Y4cTWASiSY0Q7kNvwFJB1K1&_nc_oc=AdptUGVPngVMP_NQ55FSm9fS_HjyOklfQU2cVjdjrnt4c0EEx44hCPLs7IFP1u2xSk0&_nc_zt=23&_nc_ht=scontent-hou1-1.xx&_nc_gid=zxy1nm2jaw_zZoCIAhA4Mg&_nc_ss=7a389&oh=00_Af3CFv4Uw2bU3Z4hGsO6exEQBFMtntl-rJWXJkcCiEwSLw&oe=69E15544',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0CKmsF3q6XxVbkvr6Pxcg8pxZMmBZpiVg1JqAbqacg65dw84hTfFGLwoJhgY7Pzxyl',
                'likes' => 408,
                'comments' => 45,
                'shares' => 6,
                'published_at' => '2026-04-08 15:00:00',
            ],
            [
                'title' => 'وزير الخدمة المدنية يستقبل عميد بلدية عين زارة',
                'text' => "وزير الخدمة المدنية يستقبل عميد بلدية عين زارة\n\nطرابلس | 8 أبريل 2026\n\nاستقبل معالي وزير الخدمة المدنية، السيد عبد المنعم إبراهيم صالح، بمكتبه، عميد بلدية عين زارة، أ. أحمد عطية، بحضور مدير مكتب العلاقات العامة والإعلام، السيد رضا بن جمعة، وذلك لبحث سبل العمل بين الوزارة والبلدية.\n\nوتناول اللقاء دعم مبادرة “تمكين” للتدريب والتطوير الوظيفي في البلديات، حيث تم التأكيد على أهمية رفع كفاءة موظفي القطاع العام، ودعوة كافة القطاعات للمشاركة الفاعلة في المبادرة بما يسهم في تطوير الأداء المؤسسي وتحسين جودة الخدمات المقدمة للمواطنين.\n\nكما تم مناقشة آليات اعتماد الملاكات الوظيفية للقطاعات بالبلدية، بالتنسيق مع وزارة الحكم المحلي، بما يضمن تنظيم الهيكل الوظيفي وتحقيق الاستخدام الأمثل للموارد البشرية.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-hou1-1.xx.fbcdn.net/v/t39.30808-6/668980224_893985077004323_2649082740320662046_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=101&ccb=1-7&_nc_sid=7b2446&_nc_ohc=DDWRHpZY9uYQ7kNvwHjLO8A&_nc_oc=AdqMuao8G3lwPa1k-RdagoGs5ZMX_pixeERNh-CLLBaQ9QUyICP2lCrC4v87U2vHbKk&_nc_zt=23&_nc_ht=scontent-hou1-1.xx&_nc_gid=zxy1nm2jaw_zZoCIAhA4Mg&_nc_ss=7a389&oh=00_Af3GbjeduiOB27nKQttnCSYwbGvOnfGCVAe94A-drA5CqA&oe=69E15A6A',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0L1TgU8uMDHDCyiFP9aUQxgQjfTx2ooEBeaPiGikT7vqZVvNGMpNvEoLdqJNee7Xil',
                'likes' => 399,
                'comments' => 16,
                'shares' => 5,
                'published_at' => '2026-04-08 14:00:00',
            ],
            [
                'title' => 'اجتماع تقابلي بين وزيري الخدمة المدنية والتخطيط',
                'text' => "اجتماع تقابلي بين وزيري الخدمة المدنية والتخطيط\n\nطرابلس | 7 أبريل 2026\n\nعُقد صباح اليوم الثلاثاء اجتماع تقابلي بين معالي وزير الخدمة المدنية أ. عبد المنعم إبراهيم صالح، ومعالي وزير التخطيط أ. محمد يوسف الزيداني.\n\nوخُصِّص هذا الاجتماع لمناقشة أولويات وزارة الخدمة المدنية خلال العام 2026، واستعراض أبرز الاحتياجات والمتطلبات اللازمة لتنفيذ خططها وبرامجها.\n\nكما تم الاتفاق على وضع خطة عمل لتنفيذ برامج مشتركة بين الوزارتين، بما يخدم المصلحة العامة ويلبي متطلبات المرحلة الراهنة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-dfw6-1.xx.fbcdn.net/v/t39.30808-6/663142469_893459023723595_2879101236308564133_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=102&ccb=1-7&_nc_sid=7b2446&_nc_ohc=nFCoLv0AN74Q7kNvwH_ikSg&_nc_oc=Adqeu9P2PVOXCtKEvO8q7fOn70AUBGS2hKmx_nY5XA6_iNx20mm4_oTXS470Lno2ShM&_nc_zt=23&_nc_ht=scontent-dfw6-1.xx&_nc_gid=Sjp-wB82LoNcWsLCh0a8sQ&_nc_ss=7a389&oh=00_Af38hHco0EHIwBfmGOt4CXJ-ekeKbOwn9KUfJU93BZZP5g&oe=69E15A25',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02CbVxLFFadHicQgfYgAe6Dkx4v2J6AE6QEaLHQ6gBHTZsGybvXMKfnZjmmbVwM7F7l',
                'likes' => 545,
                'comments' => 41,
                'shares' => 1,
                'published_at' => '2026-04-07 18:00:00',
            ],
            [
                'title' => 'في إطار تطوير الأداء الحكومي.. اجتماع تحضيري لإطلاق مبادرة "تمكين" للتدريب والتطوير الوظيفي',
                'text' => "في إطار تطوير الأداء الحكومي.. اجتماع تحضيري لإطلاق مبادرة \"تمكين\" للتدريب والتطوير الوظيفي\n\nطرابلس | 7 أبريل 2026\n\nفي سياق خطة وزارة الخدمة المدنية للتدريب والتطوير، عقد معالي وزير الخدمة المدنية، السيد عبدالمنعم إبراهيم صالح، اجتماعًا مع اللجنة التحضيرية لمبادرة \"تمكين\" للتدريب والتطوير الوظيفي، وذلك استعدادًا لإطلاقها خلال الأيام القليلة المقبلة.\n\nوتستهدف المبادرة موظفي الدولة في مختلف القطاعات، بهدف رفع كفاءتهم وتعزيز قدراتهم المهنية، عبر برامج تدريبية حديثة ومجانية تواكب متطلبات المرحلة واحتياجات العمل الحكومي.\n\nوتناول الاجتماع آليات تنفيذ المبادرة، وخطة العمل، وتحديد المواعيد النهائية للإطلاق، بما يضمن تحقيق أهدافها بكفاءة وفاعلية.\n\nوأكدت وزارة الخدمة المدنية أن مبادرة \"تمكين\" تمثل خطوة مهمة نحو تطوير الموارد البشرية وبناء جهاز إداري أكثر كفاءة، بما يسهم في تحسين جودة الخدمات المقدمة للمواطنين.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-dfw5-2.xx.fbcdn.net/v/t39.30808-6/667836866_893418430394321_7665061864906243901_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=107&ccb=1-7&_nc_sid=7b2446&_nc_ohc=ybycBRx5HCAQ7kNvwEvnSwD&_nc_oc=AdrHoPs1HUiUz956vERkQ8ux0dqHzok0LkOOMUw7nmaR2EcorlwzjXeKMfZqFpoL4oY&_nc_zt=23&_nc_ht=scontent-dfw5-2.xx&_nc_gid=Sjp-wB82LoNcWsLCh0a8sQ&_nc_ss=7a389&oh=00_Af04CXuxj5vz1eMsgqqfNZprVniZToPKji9ocNOUYzKhCA&oe=69E13F79',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0PtsSaSgBN7JVPTWK5fZ8pRWWcjKWm54RE92m93BuJNQY9bVgykcbkaGgYGQFcFYRl',
                'likes' => 549,
                'comments' => 48,
                'shares' => 3,
                'published_at' => '2026-04-07 17:00:00',
            ],
            [
                'title' => 'وزير الخدمة المدنية يلتقي مدير مكتب ترهونة',
                'text' => "وزير الخدمة المدنية يلتقي مدير مكتب ترهونة\n\nطرابلس | 7 أبريل 2026\n\nالتقى معالي وزير الخدمة المدنية السيد عبد المنعم إبراهيم صالح مدير مكتب الخدمة المدنية ترهونة، لبحث أوضاع المكتب وسير العمل والوقوف على احتياجاته والعراقيل التي تواجهه.\n\nوأكد معاليه على أهمية تفعيل التدريب الوظيفي ومساهمة المكتب في إنجاح مبادرة “تمكين”، بما يسهم في رفع كفاءة الموظفين، مشددًا على ضرورة الإسراع في اعتماد الملاكات الوظيفية لتنظيم العمل وتحسين الأداء.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-dfw6-1.xx.fbcdn.net/v/t39.30808-6/668535042_893319430404221_5672930059872828154_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=102&ccb=1-7&_nc_sid=7b2446&_nc_ohc=h8eS2uUTi1cQ7kNvwHw6ImD&_nc_oc=AdoAF5BYKw8G_y3R6DgyzzNKJSY4UiIw87oB4g5NcjiwVhbHJ53FDYom9BT2rw5ggSk&_nc_zt=23&_nc_ht=scontent-dfw6-1.xx&_nc_gid=Sjp-wB82LoNcWsLCh0a8sQ&_nc_ss=7a389&oh=00_Af25RstvY-4Xdb5IWs9mw0tJH6hoYUYKIFkD9iPePKwP5A&oe=69E13FBE',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid025eqnVmuRtaSxYkTSETusov7WoU6nUvBj7DsfSarDJ27qx6qEv7untxLMu1aU9G9Fl',
                'likes' => 550,
                'comments' => 50,
                'shares' => 4,
                'published_at' => '2026-04-07 16:00:00',
            ],
            [
                'title' => 'رئيس لجنة الإفراجات المالية يتابع سير عمل اللجنة',
                'text' => "رئيس لجنة الإفراجات المالية يتابع سير عمل اللجنة\n\nطرابلس | 6 أبريل 2026\n\nتابع رئيس لجنة الإفراجات المالية السيد محمد المختار سير العمل والاطلاع على آلية الأداء المتبعة، حيث عقد اجتماعاً مع أعضاء اللجنة والفريق الفني لمناقشة آليات العمل التي سيتم تنفيذها خلال المرحلة المقبلة، بما يضمن انسيابية الإجراءات وتحقيق الأهداف المرجوة، بما يسهم في معالجة ملف الإفراجات المالية وفق أسس تنظيمية وإدارية منظمة، وبما يواكب تطلعات الوزارة نحو تعزيز كفاءة الأداء المؤسسي.\n\nوقد قدم رئيس وأعضاء الفريق الفني عرضاً توضيحياً حول آلية العمل المعتمدة، والإجراءات المتخذة في مجالات الأرشفة والمراجعة الإلكترونية، بما يدعم سرعة إنجاز المعاملات ورفع مستوى الدقة والشفافية في تنفيذ المهام المناطة باللجنة.\n\nوأكد السيد رئيس اللجنة على أهمية تكامل الجهود بين أعضاء اللجنة والفريق الفني، والعمل بروح الفريق الواحد، بما يعزز من كفاءة الأداء ويسهم في تحقيق النتائج المستهدفة وفق أعلى معايير الجودة والحوكمة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-ord5-2.xx.fbcdn.net/v/t39.30808-6/666645288_892710930465071_7324586092985893710_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=102&ccb=1-7&_nc_sid=7b2446&_nc_ohc=KWyPeDff6gAQ7kNvwHFtAoD&_nc_oc=AdoXG9vxb_bAG4NWO2CECg-L1LlKovhKD_9GPOHf9tW72OI0fdYZvo4qYHaXd8myHXk&_nc_zt=23&_nc_ht=scontent-ord5-2.xx&_nc_gid=-zs-3BYbBMI990k_HynQJw&_nc_ss=7a389&oh=00_Af0oHqt492K1itKNNPcHvpQGlcsdR3JOeDz3Fs6cuBQi3A&oe=69E14B00',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0CjoQtsWcccrdfX2gRfH2cNQ6EDXRfL3YvfiiDNrqF6epk63GsmaR6ErKSvRZdX3nl',
                'likes' => 2043,
                'comments' => 362,
                'shares' => 44,
                'published_at' => '2026-04-06 18:00:00',
            ],
            [
                'title' => 'وزارة الخدمة المدنية والمجلس الوطني للتطوير الاقتصادي والاجتماعي يناقشان تجديد اتفاقية التعاون المشترك',
                'text' => "وزارة الخدمة المدنية والمجلس الوطني للتطوير الاقتصادي والاجتماعي يناقشان تجديد اتفاقية التعاون المشترك\n\nطرابلس | 6 أبريل 2026\n\nالتقى صباح اليوم الاثنين بمقر المجلس، معالي وزير الخدمة المدنية السيد عبد المنعم إبراهيم بالدكتور محمود أحمد الفطيسي، المدير العام للمجلس الوطني للتطوير الاقتصادي والاجتماعي.\n\nوخلال الاجتماع، ناقش الطرفان آليات ومجالات التعاون المشترك، وسبل تطوير العمل المؤسسي وتعزيز بناء القدرات بما يسهم في رفع كفاءة الأداء الحكومي.\n\nكما تمت مناقشة تجديد اتفاقية التعاون بين الوزارة والمجلس، والعمل على تشكيل فريق عمل مشترك يضم خبراء من الجانبين لمتابعة تنفيذ بنود الاتفاقية وتعزيز التعاون الفني والإداري.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-ord5-3.xx.fbcdn.net/v/t39.30808-6/667575067_892614737141357_4629148131812346277_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=104&ccb=1-7&_nc_sid=7b2446&_nc_ohc=fwCB3fwxjs8Q7kNvwEOui_i&_nc_oc=AdrmhLNZRQWfZ_ambj-RmgTLhExodLHMai8EwaHv34iLhi7QyYKCyFA6ZL2wen1JCC4&_nc_zt=23&_nc_ht=scontent-ord5-3.xx&_nc_gid=-zs-3BYbBMI990k_HynQJw&_nc_ss=7a389&oh=00_Af1fKSg1oGX-8YmOx6V-MwuR9yQBq-hIEDo4h_P5yPTtWQ&oe=69E1244E',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0HL48jjv4992153gJzE4HnAFktn2a38Vo9pPKwGZv9aMWGTk56DHGj2uRtfxCv14kl',
                'likes' => 467,
                'comments' => 38,
                'shares' => 3,
                'published_at' => '2026-04-06 17:00:00',
            ],
            [
                'title' => 'فريق من مفتشي الإدارة يقوم بجولة تفتيشية على جهاز الحرس البلدي',
                'text' => "فريق من مفتشي الإدارة يقوم بجولة تفتيشية على جهاز الحرس البلدي\n\nقام مفتشو الوظيفة العامة بالإدارة بجولة تفتيشية لجهاز الحرس البلدي، بهدف الوقوف على مدى تطبيق أحكام قانون العمل، ولائحته التنفيذية، والتشريعات المنظمة للوظيفة العامة.\n\nتأتي هذه الجولات تنفيذاً لتعليمات معالي الوزير في إطار متابعة الجهات الخاضعة لرقابة التفتيش الوظيفي، ووفقاً لخطة عمل الإدارة للعام 2026.\n\nوسيتم إحالة نتائج هذه الجولات إلى الإدارة المختصة لاتخاذ الإجراءات المناسبة حيال الملاحظات المسجّلة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-ord5-3.xx.fbcdn.net/v/t39.30808-6/661773984_892470030489161_3247070794540461604_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=104&ccb=1-7&_nc_sid=7b2446&_nc_ohc=-j_xms4DyiwQ7kNvwGeghwa&_nc_oc=AdoMYUurDbdZWtY4VRCX4OWeqX3S6oJIOxH9YFjDLOnS1JT99W292GRn64g2B2AUEvw&_nc_zt=23&_nc_ht=scontent-ord5-3.xx&_nc_gid=-zs-3BYbBMI990k_HynQJw&_nc_ss=7a389&oh=00_Af1ehZzLL6UYAJODKDXLYRrusmEsQk2IxjuVM-qC2m6UEw&oe=69E14DDC',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02gbnHMHnWRwYpVMtiSWv3rEPgXJA8j1qi1wd34QVv7258nBFuZVktNz34ypYQJYGXl',
                'likes' => 345,
                'comments' => 24,
                'shares' => 0,
                'published_at' => '2026-04-06 12:00:00',
            ],
            [
                'title' => 'نحو تطوير الأداء الحكومي .. استعدادات لإطلاق مبادرة "تمكين" الوطنية',
                'text' => "نحو تطوير الأداء الحكومي .. استعدادات لإطلاق مبادرة \"تمكين\" الوطنية\n\nعقد معالي وزير الخدمة المدنية السيد. عبدالمنعم إبراهيم صالح، اليوم الأحد اجتماعاً بمقر ديوان الوزارة، بحضور السيد وكيل الوزارة لشؤون التطوير الوظيفي، ورئيس مجلس إدارة المعهد الوطني للإدارة وعدد من أعضاء مجلس الإدارة، إلى جانب مدير إدارة التدريب، ومدير إدارة متابعة المكاتب، ومدير مكتب التخطيط الإستراتيجي، وذلك في اطار استكمال الترتيبات النهائية لإطلاق مبادرة \"تمكين\" الوطنية لتدريب وتطوير موظفي قطاع الدولة.\n\nوتهدف المبادرة الى رفع كفاءة موظفي القطاع العام، وتنمية مهاراتهم المهنية والإدارية، بما يسهم في تعزيز الأداء المؤسسي والارتقاء بجودة الخدمات العامة.\n\nحيث ناقش الاجتماع آليات تنفيذ المبادرة، والخطة التدريبية المقترحة، والبرامج المستهدفة، إضافة إلى تنظيم إجراءات التسجيل والتنسيق بين الجهات ذات العلاقة، بما يضمن جاهزية التنفيذ والانطلاق الفعلي للمبادرة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-atl3-2.xx.fbcdn.net/v/t39.30808-6/660090188_891940530542111_1599560333797508704_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=100&ccb=1-7&_nc_sid=7b2446&_nc_ohc=6H-8BQ27RZcQ7kNvwFQUpN1&_nc_oc=Adp_TgwtwwMWZj6Jsia8qmKDvv_2RoHnkXkx53k5_bLV_B_ApoxrB8zfcyMoUGJhyvg&_nc_zt=23&_nc_ht=scontent-atl3-2.xx&_nc_gid=Oyp4oMAV3nwM3pgbhrBpgw&_nc_ss=7a389&oh=00_Af3RPf2ClSZuMjIK8p7GPFlZwunjqg3b9OLOWAc__I3e6g&oe=69E1559B',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02vSFtCVaU6BEZdGDp71kqqnxNokGGCYeaTHFi7MSB8cSAkjAZ4F2VzLjmTTitM6Ril',
                'likes' => 1033,
                'comments' => 128,
                'shares' => 6,
                'published_at' => '2026-04-05 18:00:00',
            ],
            [
                'title' => 'تكليف محمد المختار برئاسة لجنة الإفراجات المالية',
                'text' => "تكليف محمد المختار برئاسة لجنة الإفراجات المالية\n\nتم اليوم الأحد الموافق 5 أبريل 2026 بمقر وزارة الخدمة المدنية، تنفيذ إجراءات تسليم واستلام رئاسة لجنة الإفراجات المالية، في إطار ضمان استمرارية العمل ورفع كفاءة الأداء.\n\nوجرت عملية التسليم والاستلام بإشراف اللجنة، حيث سلّم السيد عبد الله سعد عبدالبارئ مهام رئاسة اللجنة إلى السيد محمد المختار، المكلف برئاسة اللجنة بموجب قرار وزير الخدمة المدنية رقم (124) لسنة 2026، وذلك تنفيذًا لتوجيهات معالي الوزير بشأن تنظيم وتسوية ملف الإفراجات المالية.\n\nويأتي هذا الإجراء ضمن جهود وزارة الخدمة المدنية لتعزيز وتيرة العمل وتسريع الإنجاز وإعادة تنظيم الملف وفق الأطر القانونية المعتمدة بما يحقق العدالة الوظيفية.\n\nوأكدت وزارة الخدمة المدنية أن اللجنة باشرت أعمالها فورًا وتواصل عملها بشكل منتظم، بما يضمن متابعة مباشرة لملف الإفراجات المالية، مع الاستمرار في العمل لإنجازه في أقرب الآجال، داعيةً كافة المعنيين إلى متابعة المنصات الرسمية للاطلاع على المستجدات.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-atl3-2.xx.fbcdn.net/v/t39.30808-6/662009869_891884613881036_4857600708096631102_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=100&ccb=1-7&_nc_sid=7b2446&_nc_ohc=KSPxXqL2i1EQ7kNvwGqqdnB&_nc_oc=AdqD030_e4XcsiinzgyJkRmRyImuJYEgqnQRwn3YQXNDvB9t-vO2H1glZuNlS5qAww8&_nc_zt=23&_nc_ht=scontent-atl3-2.xx&_nc_gid=Oyp4oMAV3nwM3pgbhrBpgw&_nc_ss=7a389&oh=00_Af2g2dN2Wr85hqo27A6NMroKZP6k8k-W6hqghaHL6liAhw&oe=69E149E2',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid01FHrCkixwHjLcPr4z8AHySGXP6yyXdPkkRjFvBVLQY1pJVqPCGM5dtYrnRUNPq1bl',
                'likes' => 5092,
                'comments' => 822,
                'shares' => 85,
                'published_at' => '2026-04-05 17:00:00',
            ],
            [
                'title' => 'منشور مصور من صفحة الوزارة',
                'text' => 'منشور مصور من صفحة الوزارة',
                'excerpt' => 'منشور مصور مستورد من صفحة وزارة الخدمة المدنية على فيسبوك.',
                'image_url' => 'https://scontent-atl3-1.xx.fbcdn.net/v/t39.30808-6/666286954_891161307286700_558789936682279246_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=105&ccb=1-7&_nc_sid=2a1932&_nc_ohc=1qpLB49boKMQ7kNvwFWOrjl&_nc_oc=AdqcYNUD5L4CRRFKGbzZeqamvOU5Etg5RT_PFr09_IucModz3rwMPzef8oUpqq7ZbUE&_nc_zt=23&_nc_ht=scontent-atl3-1.xx&_nc_gid=Oyp4oMAV3nwM3pgbhrBpgw&_nc_ss=7a389&oh=00_Af2VQe72OlG0KwSrQaqVIiv94JBbGR1R_9DAKya3zlobJg&oe=69E14FE5',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/1435497234340766:1435497234340766',
                'likes' => 528,
                'comments' => 33,
                'shares' => 0,
                'published_at' => '2026-04-04 12:00:00',
            ],
            [
                'title' => 'الخدمة المدنية تبحث آليات تنفيذ قرار تنظيم الاتفاقيات التدريبية مع الجهات المحلية والدولية',
                'text' => "الخدمة المدنية تبحث آليات تنفيذ قرار تنظيم الاتفاقيات التدريبية مع الجهات المحلية والدولية\n\nطرابلس | 2 أبريل 2026\n\nفي إطار تنفيذ قرار مجلس وزراء حكومة الوحدة الوطنية رقم (333) لسنة 2025 بشأن تنظيم عقد الاتفاقيات التدريبية مع الجهات المحلية والدولية، عُقد اليوم الخميس بمقر ديوان وزارة الخدمة المدنية اجتماعٌ برئاسة السيد محمد صالح المختار، وكيل الوزارة لشؤون التطوير الوظيفي، وبحضور المهندس صلاح القماطي، مدير إدارة التدريب والتطوير الوظيفي، والسيدة آمال الشريف، مدير مكتب التعاون الدولي.\n\nوناقش الاجتماع آلية تنفيذ القرار، وتنظيم وتفعيل قنوات التواصل مع المنظمات الدولية والإقليمية، وبالتنسيق مع الجهات ذات العلاقة بما يعزز الدور المؤسسي للوزارة في مجال التدريب والتطوير الوظيفي، ويضمن الاستفادة المثلى من البرامج والمبادرات النوعية، بما يسهم في رفع كفاءة الموارد البشرية وتحسين الأداء داخل الجهاز الإداري للدولة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-phl2-1.xx.fbcdn.net/v/t39.30808-6/661058299_889517097451121_1500483202468519201_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=111&ccb=1-7&_nc_sid=7b2446&_nc_ohc=Tqx_CaGOtp0Q7kNvwEmO_ni&_nc_oc=Ado98THYnHKprx-ENC37nneDBC1hNbP-xD7J6wGHsgmHn6BeaLbNA0AzJFKXWr5fvW0&_nc_zt=23&_nc_ht=scontent-phl2-1.xx&_nc_gid=lhIh5zL1bi4umTv-ss3EXA&_nc_ss=7a389&oh=00_Af0SUYrNeV8kb_MlDW461AR6GILeiqsHqwaV9tullNfZ3g&oe=69E15AA9',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02nnRkUrLPCJqe9z5TWWHNKKRwE6unsGNDpC1R2z32oB31ipYdVNcwxpoydGTt8TLXl',
                'likes' => 545,
                'comments' => 43,
                'shares' => 9,
                'published_at' => '2026-04-02 18:00:00',
            ],
            [
                'title' => 'وزارة الخدمة المدنية تسلّم قرارات اعتماد (13) ملاكًا وظيفيًا',
                'text' => "وزارة الخدمة المدنية تسلّم قرارات اعتماد (13) ملاكًا وظيفيًا\n\nطرابلس | 2 أبريل 2026\n\nفي إطار تنفيذ خطة الوزارة لاعتماد الملاكات الوظيفية وتنظيم العمل داخل الوحدات الإدارية، تم تسليم قرارات اعتماد (13) ملاكًا وظيفيًا لعدد من الجهات، بعد استكمال إجراءات المراجعة والاعتماد.\n\nوشملت الجهات المستفيدة:\nمستشفى الجمهورية التعليمي بنغازي، مستشفى القيقب القروي، مستشفى أم الرزم، مستشفى القبة، مستشفى مرتوبة القروي، مركز سوسة لعلاج السكر، المركز الوطني لتشخيص وعلاج العقم البيضاء، كلية تقنية الحاسوب بنغازي، مستشفى المخيلي العام، مستشفى مراوة القروي، مركز بيت ثامر لغسيل الكلى، مستشفى الحنية القروي، ومستشفى مسوس القروي.\n\nوقد قام السيد عادل عمار، مدير إدارة التنظيم الإداري والملاكات، بتسليم قرارات اعتماد هذه الملاكات للجهات المستفيدة.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-phl2-1.xx.fbcdn.net/v/t39.30808-6/662604100_889427884126709_5519156206781012618_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=103&ccb=1-7&_nc_sid=7b2446&_nc_ohc=4l1N2fay-N8Q7kNvwFvX6Nn&_nc_oc=AdrQcxGKedy27atIlzSShyyJxvJdXVZJFkRN_NVnEGGEECaABzW-jg2LC31Uw-ChAhw&_nc_zt=23&_nc_ht=scontent-phl2-1.xx&_nc_gid=lhIh5zL1bi4umTv-ss3EXA&_nc_ss=7a389&oh=00_Af14PQAxBQVv8vxkkD2rPpBga1rEU7vzbO2e0OdnmJ5tTQ&oe=69E1561B',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid02XSnZbq38xDbZKsRV8NMjTyA4nfncaP8aSf69LzaHEvkY1owcDizutYrZG742foil',
                'likes' => 1719,
                'comments' => 228,
                'shares' => 30,
                'published_at' => '2026-04-02 17:00:00',
            ],
            [
                'title' => 'تلقى معالي وزير الخدمة المدنية عبد المنعم إبراهيم صالح اتصالًا هاتفيًا من مدير عام المنظمة العربية للتنمية الإدارية',
                'text' => "تلقى معالي وزير الخدمة المدنية عبد المنعم إبراهيم صالح اتصالًا هاتفيًا من الدكتور ناصر القحطاني، مدير عام المنظمة العربية للتنمية الإدارية، التابعة لجامعة الدول العربية، وذلك لبحث سبل تعزيز التعاون المشترك.\n\nوتناول الاتصال مناقشة عدد من الموضوعات ذات الاهتمام المشترك، وفي مقدمتها الاستعدادات الجارية لعقد اجتماع الجمعية العمومية للمنظمة، والمقرر انعقاده خلال شهر يونيو القادم في القاهرة.\n\nوأكد الجانبان أهمية تعزيز التنسيق والتعاون في مجالات تطوير الإدارة العامة وبناء القدرات، بما يسهم في دعم جهود الإصلاح الإداري والارتقاء بمستوى الأداء المؤسسي.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-phl2-1.xx.fbcdn.net/v/t39.30808-6/658413684_889262114143286_7426721108506937806_n.jpg?stp=dst-jpg_p180x540_tt6&_nc_cat=104&ccb=1-7&_nc_sid=7b2446&_nc_ohc=R4ypdGuyXZgQ7kNvwH1NjzM&_nc_oc=AdqqmYkx3DanfxE_cpe-9vZaq_tXe0LubpRfyAuNzblqi_H1n9-aTyL93tuu0z00yaQ&_nc_zt=23&_nc_ht=scontent-phl2-1.xx&_nc_gid=lhIh5zL1bi4umTv-ss3EXA&_nc_ss=7a389&oh=00_Af2p9798QLOx0yC-vEqobox66Yt558NBpMInWmpUZ2n9Fw&oe=69E15483',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0gBsBRN38PQZawYiirjeEbP6YoEAVXxPvpAyc4rLKGKfDkFA8CLMm9b695FApbWaXl',
                'likes' => 497,
                'comments' => 60,
                'shares' => 8,
                'published_at' => '2026-04-02 16:00:00',
            ],
            [
                'title' => 'وزارة الخدمة المدنية تتابع تنفيذ خطة التدريب بوزارة التخطيط لتعزيز التنسيق المؤسسي',
                'text' => "وزارة الخدمة المدنية تتابع تنفيذ خطة التدريب بوزارة التخطيط لتعزيز التنسيق المؤسسي\n\nطرابلس | 1 ابريل 2026\n\nتنفيذاً لقرار مجلس وزراء لحكومة الوحدة الوطنية رقم (333) لسنة 2025، وعملاً بتعليمات معالي وزير الخدمة المدنية، وبالتنسيق المباشر مع وكيل الوزارة لشؤون التطوير الوظيفي، قامت إدارة التدريب والتطوير الوظيفي بوزارة الخدمة المدنية بزيارة ميدانية إلى وزارة التخطيط.\n\nوتهدف هذه الزيارة إلى متابعة تنفيذ الخطة التدريبية المعتمدة لوزارة التخطيط من خلال إجراء المسوحات والاستطلاعات اللازمة، إلى جانب تقديم المقترحات والتصورات الكفيلة بضمان الترابط بين خطط التدريب والتطوير بالوحدات الإدارية، وبما ينسجم مع أهداف وزارة التخطيط.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-ord5-2.xx.fbcdn.net/v/t39.30808-6/659191598_888726830863481_113930401265823688_n.jpg?stp=dst-jpg_p480x480_tt6&_nc_cat=102&ccb=1-7&_nc_sid=7b2446&_nc_ohc=Tpjdy1FfrnsQ7kNvwFJKwL_&_nc_oc=AdphXc7_0tRXQ3evGQ0dQM__LDRNrQ47mRgldBxFlkd1oKu7EpyVVY0TYo2kSCH5NVY&_nc_zt=23&_nc_ht=scontent-ord5-2.xx&_nc_gid=hd2955H-n-gJ04GYFO6beQ&_nc_ss=7a389&oh=00_Af0fZVeLamwWhYodrk2Efe-2CegglA5_6PFBn5XhbpG4hQ&oe=69E1489F',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0xbdb8NuuHhBvZywWoj6xdP7gmYZ9qpHdfMoE4p4bNZo5DppuQmLZ5Bswj1Bm6etcl',
                'likes' => 290,
                'comments' => 26,
                'shares' => 3,
                'published_at' => '2026-04-01 17:00:00',
            ],
            [
                'title' => 'اجتماع لجنة إعداد الخطة الاستراتيجية بوزارة الخدمة المدنية',
                'text' => "اجتماع لجنة إعداد الخطة الاستراتيجية بوزارة الخدمة المدنية\n\nطرابلس | 1 أبريل 2026\n\nعُقد اليوم بمقر وزارة الخدمة المدنية اجتماع لجنة إعداد الخطة الاستراتيجية، بحضور معالي وزير الخدمة المدنية عبد المنعم إبراهيم صالح، وذلك في إطار متابعة أعمال اللجنة، حيث أكد معالي الوزير خلال الاجتماع دعمه الكامل لعمل اللجنة، مشددًا على أهمية إعداد خطة استراتيجية متكاملة ترتكز على أسس علمية وتواكب متطلبات تطوير الأداء المؤسسي، بما يسهم في رفع كفاءة القطاع العام وتحسين جودة الخدمات.\n\nكما تم خلال الاجتماع استعراض ما تم إنجازه من أعمال، ومناقشة آليات استكمال إعداد الخطة، إلى جانب تقييم الوضع الحالي ووضع الأولويات للفترة القادمة، بما يضمن تحقيق الأهداف المرجوة وفق جدول زمني واضح.\n\nويأتي هذا الاجتماع ضمن جهود الوزارة لتعزيز التخطيط الاستراتيجي وترسيخ مبادئ الحوكمة والتطوير المؤسسي.\n\n#وزارة_الخدمة_المدنية",
                'image_url' => 'https://scontent-ord5-2.xx.fbcdn.net/v/t39.30808-6/658217818_888421277560703_8573627470433961546_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=102&ccb=1-7&_nc_sid=7b2446&_nc_ohc=N5OhUOYXTOMQ7kNvwFQch2a&_nc_oc=AdohE9SRLvzVGq_-GVR_2KTPXplDvBhX2gjDlBRlCge38FbbCiCkggzh4V2BoxJBx4A&_nc_zt=23&_nc_ht=scontent-ord5-2.xx&_nc_gid=hd2955H-n-gJ04GYFO6beQ&_nc_ss=7a389&oh=00_Af2KtuPL5WzR7rsQBuYtKHESGlbHqY26rUWePxinshzkhQ&oe=69E13C02',
                'facebook_url' => 'https://www.facebook.com/civilservice.gov/posts/pfbid0huuGdmjawDC6gJ1HWo1QzM3qmQET7kuu52AxZiFQDkjxPqgf8THWYvmV5oGpEvoEl',
                'likes' => 509,
                'comments' => 53,
                'shares' => 5,
                'published_at' => '2026-04-01 16:00:00',
            ],
        ];
    }
}
