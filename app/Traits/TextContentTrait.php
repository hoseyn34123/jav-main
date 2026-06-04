<?php

namespace App\Traits;

use App\Models\Language;
use App\Models\Text;

trait TextContentTrait
{


    public function setTextFieldForLanguage(array $data,int $language_id){
        foreach($data as $key => $content){
            $field = $this->texts()->language($language_id)->where("field_name",$key)->first();
            if (!$field) {
                $this->texts()->create([
                    'language_id' => $language_id,
                    'field_name' => $key,
                    'content' => $content,
                ]);
            }else{
                $field->update([
                    'content' => $content,
                ]);
            }
        }
    }
    public function texts()
    {
        return $this->morphMany(Text::class, 'morphable');
    }
    public function getTextByLanguage(string $field,int|string $lang_id = 'default')
    {
        if ($lang_id == 'default') {
            $lang_id = Language::where("default",1)->first()->id;
        }
        $item = @$this->texts()->language($lang_id)->where("field_name",$field)->first();
        return @$item->content;
    }
    public function getDefaultTitleAttribute(){
        return $this->getTextByLanguage("title") ?? '';
    }
}
