<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@hacknews.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $categories = collect([
            'Threats' => 'Phishing, ransomware, scams and the attacks readers actually face.',
            'AI Security' => 'How artificial intelligence changes security, for better and worse.',
            'Privacy' => 'Protecting your accounts, devices and personal information.',
            'Tutorials' => 'Step-by-step guides you can follow at home.',
            'Tools' => 'Practical tools and settings that improve your security.',
        ])->mapWithKeys(fn ($description, $name) => [
            $name => Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description]
            ),
        ]);

        $tagNames = [
            'Phishing', 'Passwords', 'Passkeys', 'Two-Factor Authentication',
            'Wi-Fi', 'Ransomware', 'Backups', 'Deepfakes', 'Android',
            'iPhone', 'Router', 'Data Breach', 'Beginner Guide',
        ];

        $tags = collect($tagNames)->mapWithKeys(fn ($name) => [
            $name => Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            ),
        ]);

        $source = Source::updateOrCreate(
            ['name' => 'HackNews Editorial'],
            [
                'website_url' => '/',
                'type' => 'website',
                'is_active' => true,
            ]
        );

        foreach ($this->articles() as $data) {
            $article = Article::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'user_id' => $admin->id,
                    'source_id' => $source->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'featured_image' => file_exists(storage_path('app/public/articles/'.Str::slug($data['title']).'.jpg'))
                        ? 'articles/'.Str::slug($data['title']).'.jpg'
                        : null,
                    'status' => 'published',
                    'published_at' => now()->subDays($data['days_ago']),
                    'meta_title' => $data['title'],
                    'meta_description' => $data['excerpt'],
                ]
            );

            $article->tags()->sync(
                collect($data['tags'])->map(fn ($name) => $tags[$name]->id)->all()
            );
        }
    }

    private function articles(): array
    {
        return [
            [
                'title' => 'How to Spot a Phishing Message Before You Click',
                'category' => 'Threats',
                'tags' => ['Phishing', 'Beginner Guide'],
                'days_ago' => 0,
                'excerpt' => 'Phishing messages are designed to make you act fast. These simple checks help you slow down and spot the warning signs.',
                'content' => <<<'TEXT'
Phishing is one of the oldest tricks on the internet, and it still works because it targets people, not computers. A phishing message pretends to come from a bank, a delivery company, a social network or even a colleague, and tries to push you to click a link, open an attachment or hand over a password or a code.

The first warning sign is urgency. Messages that say your account will be closed today, a parcel will be returned within hours, or a payment failed and must be fixed immediately are trying to stop you from thinking. Real organisations do send urgent notices sometimes, but a message that pressures you to act in the next few minutes deserves extra suspicion, not faster clicking.

Next, check the sender carefully. Look at the full email address or phone number, not just the display name, which is easy to fake. A message from a bank should come from that bank's real domain. Small changes, extra letters, or a free email address behind a company name are strong signs of a fake. The same applies to links: before tapping, look at where the link really goes. On a phone you can often press and hold a link to preview its destination.

Be careful with unexpected attachments and requests for codes. A genuine company will not ask you to share a one-time login code, and it will not ask you to install software from a link in a message. If a message asks for a code that just arrived on your phone, stop: that code is meant for you alone, and sharing it can hand your account to someone else.

The safest habit is to go around the message. If it claims to be from your bank, open the bank's app or type its address yourself instead of using the link provided. If it claims a parcel is waiting, check the tracking number on the courier's official site. This takes a few extra seconds and removes the attacker's main weapon, which is the link they control.

Finally, if you already clicked and entered information, act quickly and calmly. Change the password from a safe device, turn on two-factor authentication, and contact the real organisation. Reporting the message as phishing in your email app also helps protect other people.
TEXT,
            ],
            [
                'title' => 'Strong Passwords and Passkeys, Explained Simply',
                'category' => 'Privacy',
                'tags' => ['Passwords', 'Passkeys', 'Beginner Guide'],
                'days_ago' => 1,
                'excerpt' => 'Long, unique passwords still matter, and passkeys make signing in both easier and safer. Here is how to use both well.',
                'content' => <<<'TEXT'
A strong password has two qualities that matter most: it is long, and it is used for only one account. Length makes guessing harder, and uniqueness means that if one website leaks its data, attackers cannot use the same password to walk into your email, your bank and your social accounts.

The easiest way to get both is a password manager. It creates long random passwords for every site and remembers them for you, so the only password you need to memorise is the one that unlocks the manager itself. Make that one a long phrase you can remember, and protect the manager with two-factor authentication.

If you prefer creating passwords yourself, use a passphrase: several unrelated words joined together, ideally with a number or symbol mixed in. A long phrase is usually stronger than a short, complicated string, and it is far easier to type correctly. Avoid names, birthdays, football teams and anything people can find on your public profiles.

Passkeys are the newer option offered by many large services. Instead of typing a secret, your phone or computer proves who you are using a cryptographic key stored on your device, usually unlocked with your fingerprint, face or device PIN. Because there is no password to type, there is nothing for a fake website to steal, and passkeys are designed to work only on the real site they were created for.

You do not have to choose one approach for everything. A practical setup is to use passkeys where they are offered, keep a password manager for the rest, and make sure your main email account has the strongest protection of all, since password resets for other services usually pass through it.

Whatever you choose, change any password you know you have reused, starting with email, banking and social accounts. That single step closes one of the most common doors attackers use.
TEXT,
            ],
            [
                'title' => 'Two-Factor Authentication: Your Second Lock',
                'category' => 'Tutorials',
                'tags' => ['Two-Factor Authentication', 'Passwords', 'Beginner Guide'],
                'days_ago' => 2,
                'excerpt' => 'A password alone is one lock. Two-factor authentication adds a second one, and setting it up takes only a few minutes.',
                'content' => <<<'TEXT'
Two-factor authentication, often shortened to 2FA, means that signing in requires two different proofs: something you know, like a password, and something you have, like your phone. Even if someone steals or guesses your password, they still cannot get in without the second proof.

The most common options are codes from an authenticator app, codes sent by text message, approval prompts in an app, security keys, and passkeys. Authenticator apps and security keys are generally stronger than text messages, because text messages can be intercepted or redirected if an attacker convinces a phone company to move your number. Still, any second factor is much better than none.

Setting it up usually follows the same pattern. Open the security settings of the account, choose two-factor or two-step verification, scan the QR code with your authenticator app, and enter the six-digit code it shows to confirm. The service will then offer backup or recovery codes. Save those somewhere safe, such as your password manager or a printed copy kept at home, because they are your way back in if you lose your phone.

Start with the accounts that matter most: your main email, your bank, your social networks and your password manager. Email comes first, because whoever controls your email can often reset the passwords of everything else.

One rule protects you from most tricks: never share a login code with anyone, even someone who claims to be from the company, the police or your bank. Real staff do not need your code. If a message or a caller asks for it, they are trying to sign in as you.

Two-factor authentication is not magic, and it works best alongside a strong, unique password. Together, they turn a stolen password from a disaster into a minor inconvenience.
TEXT,
            ],
            [
                'title' => 'Using Public Wi-Fi Without Giving Away Your Accounts',
                'category' => 'Privacy',
                'tags' => ['Wi-Fi', 'Beginner Guide'],
                'days_ago' => 3,
                'excerpt' => 'Café and airport Wi-Fi is convenient, but you do not control the network. A few habits keep your accounts safe on it.',
                'content' => <<<'TEXT'
Public Wi-Fi in cafés, hotels, airports and trains is shared with strangers, and you usually know nothing about who runs the network or who else is connected to it. That does not mean you must avoid it completely, but it does mean you should treat it as untrusted.

The good news is that most websites and apps now use encryption, shown by the padlock in your browser. That encryption protects the content of your connection even on an open network. What it does not protect you from is a fake network with a convincing name. An attacker can create a hotspot called something like the café's name with one letter changed, hoping you connect to theirs instead.

Before joining, confirm the exact network name with staff or a printed sign. Be suspicious of open networks that ask you to install an app or a certificate to get online, and never enter your email or social password into a Wi-Fi login page. A legitimate sign-in page may ask for a room number or a code from a receipt, not the password to your accounts.

For sensitive tasks such as banking, your mobile data connection is usually the safer choice. If you must use public Wi-Fi, a reputable VPN can add an extra layer of encryption, though it shifts trust to the VPN provider rather than removing it entirely, so choose one with a clear privacy policy.

Turn off automatic joining of open networks in your phone settings, and forget networks you no longer use. This stops your device from quietly connecting to a lookalike network later. Keeping your phone and apps updated also matters, because updates fix the flaws that network attacks try to exploit.

Public Wi-Fi is fine for reading the news and watching videos. For passwords, payments and private documents, a little patience until you reach a network you trust is the cheapest security you can buy.
TEXT,
            ],
            [
                'title' => 'Ransomware and the 3-2-1 Backup Rule',
                'category' => 'Threats',
                'tags' => ['Ransomware', 'Backups'],
                'days_ago' => 4,
                'excerpt' => 'Ransomware locks your files and demands payment. Regular backups, kept the right way, are what turn that crisis into a bad day.',
                'content' => <<<'TEXT'
Ransomware is malicious software that encrypts your files so you cannot open them, then demands payment for the key. It spreads through phishing attachments, fake downloads, unpatched software and stolen remote-access passwords. Paying is risky: there is no guarantee the criminals will restore your files, and payment marks you as someone willing to pay.

The strongest defence is a backup that ransomware cannot reach. Security professionals often describe this with the 3-2-1 rule: keep three copies of important data, on two different types of storage, with one copy kept somewhere separate from your main computer.

In practice for a home user, that might mean your files on your computer, a copy on an external drive that you plug in only while backing up, and another copy in a cloud storage service. The external drive being disconnected most of the time is important, because ransomware running on your computer can encrypt any drive that is attached and writable.

Cloud storage needs care too. Some services keep previous versions of files, which can save you if encrypted versions are synced over the good ones. Check whether your provider offers version history or a recycle bin, and make sure the account itself has a strong password and two-factor authentication, so an attacker cannot simply delete your backups.

Backups only count if they work. Every few months, restore a few files to a test folder and open them. This small check catches silent failures, full drives and backup jobs that stopped running long ago.

Prevention still matters: keep your system and apps updated, be careful with attachments, and give everyday accounts only the permissions they need. But if ransomware ever gets through, a tested 3-2-1 backup is what lets you wipe the machine, restore your files and move on without paying anyone.
TEXT,
            ],
            [
                'title' => 'How to Spot a Fake AI Video',
                'category' => 'AI Security',
                'tags' => ['Deepfakes', 'Beginner Guide'],
                'days_ago' => 5,
                'excerpt' => 'AI can now imitate real people in video and audio. These checks help you judge whether a clip deserves your trust.',
                'content' => <<<'TEXT'
Artificial intelligence tools can generate convincing video and audio of real people saying things they never said. These fakes, often called deepfakes, are used for scams, fake celebrity endorsements and misleading political clips. The technology keeps improving, so spotting a fake by looking for blurry edges is no longer enough.

Start with context instead of pixels. Where did the clip come from, and who benefits if you believe it? A video that appears only on anonymous accounts, with no coverage from established news outlets, deserves caution. Search for the claim in words rather than sharing the clip, and see whether independent sources report the same event.

Listen and watch for small inconsistencies. Voices may sound flat or slightly robotic, lip movements may not match the words, and hands, teeth, jewellery or backgrounds can still look odd in generated video. None of these signs proves a fake on its own, and their absence proves nothing either, but several together are a warning.

Be especially careful with urgent requests. Scams now use cloned voices of family members or managers asking for money or codes. If a call or voice note asks for something unusual, hang up and contact the person through a number or app you already trust. Families can also agree on a simple code word for real emergencies.

Reverse image search can help with still frames: take a screenshot and search for it to see whether the image comes from an older, unrelated event. Checking the date and place a video was first posted often reveals recycled footage presented as new.

The healthiest habit is a pause before sharing. Emotional clips are designed to spread before anyone checks them. A minute spent verifying protects your friends and family from becoming the next audience for a fake.
TEXT,
            ],
            [
                'title' => 'Phone App Permissions: What to Allow and What to Refuse',
                'category' => 'Privacy',
                'tags' => ['Android', 'iPhone', 'Beginner Guide'],
                'days_ago' => 6,
                'excerpt' => 'Many apps ask for more access than they need. Reviewing permissions takes minutes and limits what a bad or careless app can collect.',
                'content' => <<<'TEXT'
When you install an app, it may ask for access to your location, camera, microphone, contacts, photos and notifications. Some of that access is necessary for the app to work. A navigation app needs your location; a flashlight app does not need your contacts. The goal is to give each app only what its job requires.

Location deserves special attention. Many apps work fine with approximate location, or with access only while you use them, rather than precise location all the time. Weather and maps are typical examples. Social and shopping apps rarely need to follow you in the background, and turning that off reduces both tracking and battery use.

Camera and microphone access should be rare and purposeful. Messaging, video calling and photo apps have a clear reason. If an app with no obvious need asks for the microphone, refuse it and see whether the app still works. Modern phones also show an indicator when the camera or microphone is active, which is worth noticing.

Photos and files can often be limited too. Both Android and iPhone let you share selected photos instead of your whole library with many apps. That is a good default for social and editing apps, because your library may contain documents, screenshots and private images you never meant to upload.

Notifications are a permission worth managing for a different reason: attention. Apps that constantly push alerts train you to tap without reading, which is exactly the habit phishing relies on. Keep notifications for messages and important services, and silence the rest.

Once in a while, open your phone's privacy or permissions settings and review the list by permission type: which apps can see your location, which can use the microphone, which can read your contacts. Removing access you do not recognise is quick, reversible, and one of the simplest privacy wins available.
TEXT,
            ],
            [
                'title' => 'Securing Your Home Router in Fifteen Minutes',
                'category' => 'Tutorials',
                'tags' => ['Router', 'Wi-Fi'],
                'days_ago' => 7,
                'excerpt' => 'Your router guards every device at home, yet it often keeps its factory settings. These steps close the most common gaps.',
                'content' => <<<'TEXT'
Your home router connects every phone, computer, television and smart device in the house to the internet. If an attacker controls it, they can redirect your traffic, spy on unencrypted connections and attack devices inside your home. Despite that, many routers still run with the settings they had when they were unboxed.

Start with the administrator password. This is different from the Wi-Fi password, and on many models it is printed on a label or set to something predictable. Sign in to the router's settings, usually through the address printed on the label or the provider's app, and change the admin password to something long and unique. Store it in your password manager.

Next, update the firmware. Router updates fix security flaws, but unlike phones, many routers do not update themselves automatically. Look for a firmware or software update option in the settings, turn on automatic updates if offered, and restart the router afterwards. If your provider manages the router, check their app for update options.

Then review the Wi-Fi settings. Use WPA2 or WPA3 encryption, not older options such as WEP or WPA. Choose a long Wi-Fi passphrase that is not your address, phone number or family name. If the router offers a guest network, use it for visitors and smart devices such as cameras and plugs, so they are separated from your main computers.

Turn off features you do not use. Remote management from the internet should be off unless you truly need it. WPS, the push-button pairing feature, has a history of weaknesses and is best disabled. UPnP, which lets devices open ports automatically, is convenient but can expose services you did not intend to publish.

Finally, restart the router occasionally and glance at the list of connected devices. If you see something you do not recognise, change the Wi-Fi passphrase and reconnect your own devices. Fifteen minutes of attention turns the most important box in your home from an open door into a proper lock.
TEXT,
            ],
            [
                'title' => 'What to Do After a Data Breach',
                'category' => 'Threats',
                'tags' => ['Data Breach', 'Passwords', 'Two-Factor Authentication'],
                'days_ago' => 8,
                'excerpt' => 'When a service you use is breached, the right response is calm and ordered. Here is the sequence that protects your other accounts.',
                'content' => <<<'TEXT'
A data breach means information held by a company, such as email addresses, passwords or personal details, has been accessed by someone who should not have it. You may hear about it from the company, from the news, or from a warning in your password manager or browser. The important thing is to act in the right order.

First, change the password for the affected account, from the official app or website that you open yourself. Breach announcements are a favourite theme for phishing, so do not follow password-reset links in unexpected messages. Make the new password long and unique, ideally generated by a password manager.

Second, think about reuse. If you used the same or a similar password anywhere else, change it there too, starting with your email, banking and social accounts. Attackers routinely try leaked email and password pairs on other services, a technique called credential stuffing, and reused passwords are what make it succeed.

Third, turn on two-factor authentication for the affected account and for your email if it is not already on. This means a leaked password alone is no longer enough to sign in as you. While you are there, review active sessions and sign out devices you do not recognise, if the service offers that option.

Next, watch for follow-up scams. After a breach, criminals often send convincing messages that mention real details about you to win trust. Treat unexpected calls and messages with extra suspicion, and verify requests through official channels.

If financial information was involved, monitor your bank statements and contact your bank about anything unfamiliar. If identity documents were exposed, follow the guidance of your local authorities, which may include reporting the incident and watching for accounts opened in your name.

A breach at a company is not your fault, and you cannot undo it. What you control is how far the damage spreads, and unique passwords plus two-factor authentication keep it contained to a single account.
TEXT,
            ],
        ];
    }
}
