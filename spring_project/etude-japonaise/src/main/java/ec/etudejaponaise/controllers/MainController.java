package ec.etudejaponaise.controllers;

import org.springframework.stereotype.Controller;
import org.springframework.web.bind.annotation.CrossOrigin;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;

@Controller
@CrossOrigin
@RequestMapping("")
public class MainController {

	@GetMapping({"", "accueil", "index"})
	public String display_index() {
		return "index";
	}
	
	@GetMapping("aikido")
	public String display_aikido() {
		return "aikido";
	}
	
	@GetMapping("enseignement")
	public String display_teaching() {
		return "teaching";
	}
	
	@GetMapping("cours")
	public String display_courses() {
		return "courses";
	}
	
	@GetMapping("lille")
	public String display_lille() {
		return "lille";
	}
	
	@GetMapping("lens")
	public String display_lens() {
		return "lens";
	}
	
	@GetMapping("roubaix")
	public String display_roubaix() {
		return "roubaix";
	}
	
	@GetMapping("brest")
	public String display_brest() {
		return "brest";
	}
	
	
	
	@GetMapping("recherche")
	public String display_reasearch() {
		return "research";
	}
	
	@GetMapping("experiences")
	public String display_experiences() {
		return "experiences";
	}
	
	@GetMapping("partenaires")
	public String display_partners() {
		return "partners";
	}
	
	@GetMapping("liens")
	public String display_links() {
		return "links";
	}
	
	@GetMapping("plan_du_site")
	public String display_siteMap() {
		return "map";
	}
}
	