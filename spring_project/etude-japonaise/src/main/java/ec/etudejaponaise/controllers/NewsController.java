package ec.etudejaponaise.controllers;

import java.util.List;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.CrossOrigin;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import ec.etudejaponaise.models.News;
import ec.etudejaponaise.services.impl.NewService;

@RestController
@CrossOrigin
@RequestMapping("news")
public class NewsController {

	@Autowired private NewService newService;
	
	@PostMapping("")
	public News save(@RequestBody News n) {
		return this.newService.save(n);
	}
	
	@GetMapping("")
	public List<News> findAll() {
		return this.newService.findAll();
	}
	
	@PutMapping("")
	public News update(@RequestBody News n) {
		return this.newService.update(n);
	}
	
	@DeleteMapping("{id}")
	public void delete(@PathVariable Long id) {
			this.newService.deleteById(id);
	}
	
	@GetMapping("{id}")
	public News findById(@PathVariable Long id) {
		System.out.println("début controller");
		return this.newService.findById(id);
	}
	
}
