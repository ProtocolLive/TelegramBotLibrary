<?php
namespace ProtocolLive\TelegramBotLibrary\TgObjects;
use ProtocolLive\TelegramBotLibrary\TblObjects\{
  TblEntities,
  TblException
};
use ProtocolLive\TelegramBotLibrary\TgAuxiliary\TgEntity;
use ProtocolLive\TelegramBotLibrary\TgEnums\{
  TgError,
  TgParseMode
};

/**
 * Messages who have a caption
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.28.00
 */
abstract readonly class TgCaptionable{
  /**
   * Caption for the animation, audio, document, paid media, photo, video or voice
   */
  public string|null $Caption;
  /**
   * For messages with a caption, special entities like usernames, URLs, bot commands, etc. that appear in the caption
   */
  public array $Entities;

  public function __construct(
    array $Data
  ){
    if(isset($Data['caption'])):
      $this->Caption = $Data['caption'];
    else:
      $this->Caption = null;
    endif;
    foreach($Data['caption_entities'] ?? [] as &$entity):
      $entity = new TgEntity($entity);
    endforeach;
    $this->Entities = $Data['caption_entities'] ?? [] ;
  }

  /**
   * @param array|object $Args Use get_defined_vars() for array
   */
  public static function Build(
    array|object $Args,
    array &$Params
  ):void{
    if(is_array($Args)):
      if(empty($Args['Caption']) === false):
        self::CheckLimitCaption($Args['Caption']);
        $Params['caption'] = $Args['Caption'];
        if($Args['Entities'] instanceof TblEntities):
          $Params['caption_entities'] = $Args['Entities']->ToArray();
        elseif($Args['ParseMode'] instanceof TgParseMode):
          //I forgot why this...
          if($Args['ParseMode'] === TgParseMode::Markdown2):
            $Params['Text'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $Params['Text']);
          endif;
          $Params['parse_mode'] = $Args['ParseMode']->value;
        endif;
        if($Args['CaptionAbove']):
          $Params['show_caption_above_media'] = true;
        endif;
      endif;
    else:
      if(empty($Args->Caption) === false):
        self::CheckLimitCaption($Args->Caption);
        $Params['caption'] = $Args->Caption;
        if($Args->Entities instanceof TblEntities):
          $Params['caption_entities'] = $Args->Entities->ToArray();
        elseif($Args->ParseMode instanceof TgParseMode):
          //I forgot why this...
          if($Args->ParseMode === TgParseMode::Markdown2):
            $Params['Text'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $Params['Text']);
          endif;
          $Params['parse_mode'] = $Args->ParseMode->value;
        endif;
        if($Args->CaptionAbove):
          $Params['show_caption_above_media'] = true;
        endif;
      endif;
    endif;
  }

  /**
   * @throws TblException
   */
  public static function CheckLimitCaption(
    string $Caption
  ):void{
    if(strlen(strip_tags($Caption)) > TgLimits::Caption):
      throw new TblException(
        TgError::LimitCaption,
        'Caption must be less than ' . TgLimits::Caption . ' characters'
      );
    endif;
  }
}