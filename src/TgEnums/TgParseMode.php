<?php
//Protocol Corporation Ltda.
//https://github.com/ProtocolLive/TelegramBotLibrary

namespace ProtocolLive\TelegramBotLibrary\TgEnums;
use ProtocolLive\TelegramBotLibrary\TblObjects\TblEntities;

/**
 * @link https://core.telegram.org/bots/api#formatting-options
 * @version 2026.11.27.00
 */
enum TgParseMode:string{
  /**
   * @link https://core.telegram.org/bots/api#markdownv2-style
   */
  case Markdown2 = 'MarkdownV2';
  /**
   * @link https://core.telegram.org/bots/api#html-style
   */
  case Html = 'HTML';
  /**
   * @link https://core.telegram.org/bots/api#markdown-style
   */
  case Markdown = 'Markdown';

  public static function Build(
    array $Args,
    array &$Params
  ):void{
    //Similarity code: TblGiftTrait, TgInlineQueryContentText
    if($Args['Entities'] instanceof TblEntities):
      $Params['text_entities'] = $Args['Entities']->ToArray();
    elseif($Args['ParseMode'] instanceof TgParseMode):
      //I forgot why this...
      if($Args['ParseMode'] === TgParseMode::Markdown2):
        $Params['caption'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $Params['caption']);
      endif;
      $Params['text_parse_mode'] = $Args['ParseMode'];
    endif;
  }
}