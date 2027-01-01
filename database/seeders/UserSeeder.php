<?php

namespace Database\Seeders;

use App\Models\{Address,AddressGroup,Tag,User};
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{

    /**
     * Set how many Users you would like to generate 
     * 
     * Default is 103
     * 
     * @var int
     */
    private static int $userCount = 103;




    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Reset the factory order counter
        \App\Models\User::resetOrder();

        $tags = Tag::all();
        $addresses = Address::select('id')->get();

        $users = User::factory(self::$userCount)
            ->create()
            ->each(function ($user) use ($tags, $addresses) {
                $assignedTagCount = rand(1,5);
                $user->tags()->sync($tags->random($assignedTagCount)->pluck('id')->toArray());
                $user->address()->save($addresses->random(1)->first());
            });

        // Reserve the first three new users for the self-join example.
        $users[0]->update(['name' => 'Ada Rivera']);
        $users[1]->update(['name' => 'Morgan Rivera', 'parent_id' => $users[0]->id]);
        $users[2]->update(['name' => 'Jamie Rivera', 'parent_id' => $users[1]->id]);

        // Assign parents at random to some of the remaining users.
        $allUserIds = $users->pluck('id')->toArray();
        $users->skip(3)->each(function ($user) use ($allUserIds) {
            if (rand(0, 1)) { // 50% chance of having a parent
                $possibleParents = array_filter($allUserIds, fn($id) => $id < $user->id);
                if (!empty($possibleParents)) {
                    $user->parent_id = $possibleParents[array_rand($possibleParents)];
                    $user->save();
                }
            }
        });

        foreach (User::whereNull('parent_id')->get() as $topLevelUser)
        {
            $topLevelUser->has_parent = false;
            $topLevelUser->save();
        }
    }
}
